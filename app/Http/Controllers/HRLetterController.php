<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HRLetterController extends Controller
{
    /**
     * عرض صفحة الإفادات
     */
    public function index()
    {
        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $employees = Employee::where('is_active', 1)
            ->whereIn('project_id', $projectIds)
            ->orderBy('name')
            ->get();
        $projects = Project::where('is_active', 1)
            ->whereIn('id', $projectIds)
            ->orderBy('name')
            ->get();
        return view('hr-letter.hr-letter', compact('employees', 'projects'));
    }

    /**
     * توليد الإفادة وحفظ البيانات في الجلسة
     */
    public function generate(Request $request)
    {
        $request->validate([
            // الحقول الأساسية
            'employee_id' => 'nullable|exists:employees,id',
            'recipient' => 'nullable|string|max:255',
            'letter_type' => 'required|in:work_certificate,service_termination,bank_certificate,leave_certificate,experience_certificate,travel_permit,external_security,security_patrol_employees,security_patrol_equipment,oil_change_request,vehicle_inspection_request,free_letter,financial_statement',
            'show_salary' => 'nullable|boolean',
            'reference_number' => 'nullable|string|max:100',
            'signature_type' => 'nullable|in:both,hr_only,ceo_only,custom,custom_two',

            // ===== تاريخ الإفادة (لا يمكن أن يكون مستقبلياً) =====
            'letter_date' => 'nullable|date|before_or_equal:today',

            // حقول التوقيع المخصص
            'custom_signature_title' => 'nullable|string|max:255',
            'custom_signature_name' => 'nullable|string|max:255',
            'custom_signature_title_2' => 'nullable|string|max:255',
            'custom_signature_name_2' => 'nullable|string|max:255',

            // حقول مشتركة
            'subject' => 'nullable|string|max:255',
            'leave_start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'termination_reason' => 'nullable|string|max:255',
            'other_reason' => 'nullable|string|max:255',
            'project_id' => 'nullable|exists:projects,id',
            'work_from' => 'nullable|date',
            'work_to' => 'nullable|date',
            'travel_date' => 'nullable|date',
            'destination' => 'nullable|string|max:255',

            // ===== حقول الإفادة الحرة =====
            'free_letter_title' => 'nullable|string|max:255',
            'free_letter_body' => 'nullable|string',

            // ===== حقول الإفادة المالية =====
            'financial_project_ids' => 'nullable|array',
            'financial_project_ids.*' => 'exists:projects,id',
            'financial_project_manual' => 'nullable|string|max:255',

            // حقول الأمن الخارجي - موظفين مسجلين
            'employee_ids' => 'nullable|array',
            'employee_ids.*' => 'exists:employees,id',

            // حقول الأمن الخارجي - موظفين غير مسجلين
            'external_employee_names' => 'nullable|array',
            'external_employee_names.*' => 'nullable|string|max:255',
            'external_employee_passports' => 'nullable|array',
            'external_employee_passports.*' => 'nullable|string|max:100',
            'external_employee_nationalities' => 'nullable|array',
            'external_employee_nationalities.*' => 'nullable|string|max:100',

            // حقول الدوريات الأمنية - موظفين مسجلين
            'security_employee_ids' => 'nullable|array',
            'security_employee_ids.*' => 'exists:employees,id',

            // حقول الدوريات الأمنية - موظفين غير مسجلين
            'security_employee_names' => 'nullable|array',
            'security_employee_names.*' => 'nullable|string|max:255',
            'security_employee_passports' => 'nullable|array',
            'security_employee_passports.*' => 'nullable|string|max:100',
            'security_employee_nationalities' => 'nullable|array',
            'security_employee_nationalities.*' => 'nullable|string|max:100',

            // حقول الدوريات الأمنية - مدينة الوصول
            'security_to_city' => 'nullable|string|max:255',

            // حقول الدوريات الأمنية - معدات
            'equipment_types' => 'nullable|array',
            'equipment_types.*' => 'nullable|string|max:255',
            'equipment_counts' => 'nullable|array',
            'equipment_counts.*' => 'nullable|integer|min:1',
            'from_city' => 'nullable|string|max:255',
            'to_city' => 'nullable|string|max:255',
            'driver_name' => 'nullable|string|max:255',
            'driver_license' => 'nullable|string|max:100',
            'driver_license_grade' => 'nullable|string|max:100',

            // حقول طلب تغيير الزيت
            'vehicle_plate_number' => 'nullable|string|max:50',
            'oil_services' => 'nullable|array',
            'oil_services.*' => 'nullable|string|max:255',
            'oil_service_custom' => 'nullable|string|max:255',

            // حقول طلب الكشف على المركبة
            'inspection_plate_number' => 'nullable|string|max:50',

            // تصميم الهيدر والفوتر
            'letter_design' => 'nullable|in:corporate,geometric,luxury,emdad,asas',
            'show_stamp' => 'nullable|boolean',
        ]);

        // التحقق من وجود الموظف الرئيسي للأنواع التي تتطلبه
        $employee = null;
        $employeeId = $request->employee_id;

        if ($employeeId && !in_array($request->letter_type, ['external_security', 'security_patrol_employees', 'security_patrol_equipment', 'oil_change_request', 'vehicle_inspection_request', 'free_letter', 'financial_statement'])) {
            $employee = Employee::with(['department', 'project'])->findOrFail($employeeId);
        } elseif ($employeeId) {
            $employee = Employee::with(['department', 'project'])->find($employeeId);
        }

        $showSalary = $request->has('show_salary');
        $showStamp = $request->has('show_stamp');
        $letterType = $request->letter_type;
        $referenceNumber = $request->reference_number ?: 'HR-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        $signatureType = $request->signature_type ?? 'both';

        // ===== تاريخ الإفادة =====
        $letterDate = $request->letter_date ?: now()->format('Y-m-d');

        // جلب بيانات المشروع إذا تم الاختيار
        $project = null;
        if ($request->project_id) {
            $project = Project::find($request->project_id);
        }

        // ===== المشاريع المالية =====
        $financialProjects = [];
        if ($request->has('financial_project_ids') && $request->financial_project_ids) {
            $financialProjects = Project::whereIn('id', $request->financial_project_ids)->get();
        }
        $financialProjectManual = $request->financial_project_manual ?? '';

        // ===== بنود الإفادة المالية =====
        $financialRows = $this->prepareFinancialRows($request);

        // جلب الموظفين الإضافيين للأمن الخارجي (مسجلين)
        $additionalEmployees = [];
        if ($request->has('employee_ids') && $request->employee_ids) {
            $additionalEmployees = Employee::whereIn('id', $request->employee_ids)->get();
        }

        // جلب الموظفين للدوريات الأمنية (مسجلين)
        $securityEmployees = [];
        if ($request->has('security_employee_ids') && $request->security_employee_ids) {
            $securityEmployees = Employee::whereIn('id', $request->security_employee_ids)->get();
        }

        // ===== معالجة الموظفين غير المسجلين (الأمن الخارجي) =====
        $externalManualEmployees = [];
        if ($request->has('external_employee_names') && $request->external_employee_names) {
            $names = $request->external_employee_names;
            $passports = $request->external_employee_passports ?? [];
            $nationalities = $request->external_employee_nationalities ?? [];

            foreach ($names as $index => $name) {
                if (!empty($name)) {
                    $externalManualEmployees[] = [
                        'name' => $name,
                        'passport' => $passports[$index] ?? '',
                        'nationality' => $nationalities[$index] ?? '',
                        'is_registered' => false,
                    ];
                }
            }
        }

        // ===== معالجة الموظفين غير المسجلين (الدوريات الأمنية) =====
        $securityManualEmployees = [];
        if ($request->has('security_employee_names') && $request->security_employee_names) {
            $names = $request->security_employee_names;
            $passports = $request->security_employee_passports ?? [];
            $nationalities = $request->security_employee_nationalities ?? [];

            foreach ($names as $index => $name) {
                if (!empty($name)) {
                    $securityManualEmployees[] = [
                        'name' => $name,
                        'passport' => $passports[$index] ?? '',
                        'nationality' => $nationalities[$index] ?? '',
                        'is_registered' => false,
                    ];
                }
            }
        }

        // ===== معالجة المعدات المتعددة =====
        $equipmentItems = $this->prepareEquipmentItems($request);

        // ===== معالجة خدمات تغيير الزيت =====
        $oilServices = [];
        if ($request->has('oil_services') && $request->oil_services) {
            foreach ($request->oil_services as $service) {
                if ($service === 'custom') {
                    if (!empty($request->oil_service_custom)) {
                        $oilServices[] = $request->oil_service_custom;
                    }
                } else {
                    $oilServices[] = $service;
                }
            }
        }

        // تحديد عنوان الخطاب حسب النوع
        $letterTitle = match($letterType) {
            'work_certificate' => 'إفادة عمل',
            'service_termination' => 'إفادة إنهاء خدمة',
            'bank_certificate' => 'إفادة مصرفية',
            'leave_certificate' => 'إفادة إجازة عمل',
            'experience_certificate' => 'شهادة خبرة',
            'travel_permit' => 'تصريح وعدم ممانعة سفر',
            'external_security' => 'إفادة للأمن الخارجي',
            'security_patrol_employees' => 'إفادة للدوريات الأمنية - موظفين',
            'security_patrol_equipment' => 'إفادة نقل معدات',
            'oil_change_request' => 'طلب تغيير زيت مركبة',
            'vehicle_inspection_request' => 'طلب الكشف على مركبة',
            'financial_statement' => 'إفادة مالية',
            'free_letter' => $request->free_letter_title ?: 'إفادة رسمية',
            default => 'إفادة رسمية',
        };

        // تحديد الجهة الافتراضية حسب النوع
        $defaultRecipient = match($letterType) {
            'external_security' => 'الأخوة جهاز الأمن الخارجي المحترمين',
            'security_patrol_employees', 'security_patrol_equipment' => 'السادة/ الدوريات والبوابات الأمنية المحترمون',
            'oil_change_request', 'vehicle_inspection_request' => 'شركة واصل الليبية',
            'financial_statement' => 'السادة / الإدارة المالية',
            default => $request->recipient ?? '',
        };

        // تحديد الموضوع الافتراضي
        $defaultSubject = match($letterType) {
            'oil_change_request' => 'طلب تغيير زيت مركبة',
            'vehicle_inspection_request' => 'طلب الكشف على مركبة',
            'leave_certificate' => 'رسالة إجازة عمل',
            default => $request->subject ?? '',
        };

        // بيانات مؤقتة في الجلسة فقط
        session(['letter_data' => [
            'employee' => $employee,
            'recipient' => $request->recipient ?? $defaultRecipient,
            'letter_type' => $letterType,
            'letter_title' => $letterTitle,
            'show_salary' => $showSalary,
            'show_stamp' => $showStamp,
            'reference_number' => $referenceNumber,
            'signature_type' => $signatureType,

            // ===== تاريخ الإفادة =====
            'letter_date' => $letterDate,

            // ===== التوقيعات المخصصة =====
            'custom_signature_title' => $request->custom_signature_title,
            'custom_signature_name' => $request->custom_signature_name,
            'custom_signature_title_2' => $request->custom_signature_title_2,
            'custom_signature_name_2' => $request->custom_signature_name_2,

            // حقول مشتركة
            'subject' => $request->subject ?? $defaultSubject,
            'leave_start_date' => $request->leave_start_date,
            'end_date' => $request->end_date,
            'termination_reason' => $request->termination_reason,
            'other_reason' => $request->other_reason,
            'project' => $project,
            'work_from' => $request->work_from,
            'work_to' => $request->work_to,
            'travel_date' => $request->travel_date,
            'destination' => $request->destination,

            // ===== حقول الإفادة الحرة =====
            'free_letter_title' => $request->free_letter_title,
            'free_letter_body' => $request->free_letter_body,

            // ===== حقول الإفادة المالية =====
            'financial_projects' => $financialProjects,
            'financial_project_manual' => $financialProjectManual,
            'financial_rows' => $financialRows,

            // حقول الأمن الخارجي - مسجلين + غير مسجلين
            'additional_employees' => $additionalEmployees,
            'external_manual_employees' => $externalManualEmployees,

            // حقول الدوريات الأمنية - مسجلين + غير مسجلين
            'security_employees' => $securityEmployees,
            'security_manual_employees' => $securityManualEmployees,
            'security_to_city' => $request->security_to_city ?? 'درنة',

            // حقول الدوريات الأمنية - معدات (متعددة)
            'equipment_items' => $equipmentItems,
            'from_city' => $request->from_city ?? 'بنغازي',
            'to_city' => $request->to_city ?? '',
            'driver_name' => $request->driver_name ?? '',
            'driver_license' => $request->driver_license ?? '',
            'driver_license_grade' => $request->driver_license_grade ?? '',

            // حقول طلب تغيير الزيت
            'vehicle_plate_number' => $request->vehicle_plate_number ?? '8/91461',
            'oil_services' => $oilServices,

            // حقول طلب الكشف على المركبة
            'inspection_plate_number' => $request->inspection_plate_number ?? '8/93334',

            // تصميم الهيدر والفوتر
            'letter_design' => $request->letter_design ?? 'corporate',

            // بيانات الشركة
            'company_name' => config('app.company_name', 'شركة القمم العالية القابضة'),
            'company_name_en' => config('app.company_name_en', 'High Peaks Holding Company'),
            'company_logo' => 'assets/images/logo.png',
            'company_address' => 'بنغازي - ليبيا',
            'company_phone' => '+218 91 234 5678',
            'company_email' => 'info@highpeaksco.com',
            'company_website' => 'www.highpeaksco.com',
            'generated_date' => now()->format('d/m/Y'),
            'letter_number' => $referenceNumber,
        ]]);

        return redirect()->route('hr-letter.index')->with('show_letter', true);
    }

    /**
     * تحضير بيانات المعدات من الطلب
     */
    private function prepareEquipmentItems(Request $request): array
    {
        $items = [];

        if ($request->has('equipment_types') && $request->has('equipment_counts')) {
            $types = $request->equipment_types;
            $counts = $request->equipment_counts;

            foreach ($types as $index => $type) {
                if (!empty(trim($type))) {
                    $items[] = [
                        'type' => trim($type),
                        'count' => (int) ($counts[$index] ?? 1),
                    ];
                }
            }
        }

        // إذا لم توجد معدات، أضف القيمة الافتراضية
        if (empty($items)) {
            $items[] = [
                'type' => 'مولدات كهربائية',
                'count' => 2,
            ];
        }

        return $items;
    }

    /**
     * تحضير بنود الإفادة المالية من الطلب
     */
    private function prepareFinancialRows(Request $request): array
    {
        $rows = [];

        // البنود تأتي من JS كـ financial_rows[0][beneficiary] ... إلخ
        if ($request->has('financial_rows') && is_array($request->financial_rows)) {
            foreach ($request->financial_rows as $row) {
                if (!is_array($row)) continue;

                $beneficiary = trim($row['beneficiary'] ?? '');
                $statement   = trim($row['statement'] ?? '');
                $bank        = trim($row['bank'] ?? '');
                $account     = trim($row['account'] ?? '');
                $holder      = trim($row['holder'] ?? '');
                $value       = (float) ($row['value'] ?? 0);

                // تجاهل الصفوف الفارغة تماماً
                if ($beneficiary === '' && $statement === '' && $bank === ''
                    && $account === '' && $holder === '' && $value == 0) {
                    continue;
                }

                $rows[] = [
                    'beneficiary' => $beneficiary,
                    'statement'   => $statement,
                    'bank'        => $bank,
                    'account'     => $account,
                    'holder'      => $holder,
                    'value'       => $value,
                ];
            }
        }

        return $rows;
    }
}