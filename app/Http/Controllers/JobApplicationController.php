<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobApplicationDocument;
use App\Models\Department;
use App\Models\Project;
use App\Models\Shift;
use App\Models\Employee;
use App\Models\EmployeeDocument;
use App\Models\JobTitle;
use App\Support\HrmsPermission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class JobApplicationController extends Controller
{
    /**
     * عرض قائمة طلبات التوظيف
     */
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        
        if (empty($projectIds)) {
            return view('job-applications.index', [
                'applications' => collect(),
                'statuses' => ['جديد', 'في انتظار المستندات', 'تم استلام المستندات', 'تم التعيين'],
                'departments' => Department::orderBy('name')->get()
            ]);
        }
        
        $query = JobApplication::with(['department', 'project', 'shift'])
            ->whereIn('project_id', $projectIds);
        
        if ($request->has('search') && $request->search) {
            $query->search($request->search);
        }
        
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        if ($request->has('from_date') && $request->from_date) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->has('to_date') && $request->to_date) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        
$applications = $query->orderBy('created_at', 'desc')->get();
$statuses = ['جديد', 'في انتظار المستندات', 'تم استلام المستندات', 'تم التعيين'];
        $departments = Department::orderBy('name')->get();
        
        return view('job-applications.index', compact('applications', 'statuses', 'departments'));
    }

    /**
     * عرض نموذج إضافة طلب جديد
     */
public function create()
    {
        $this->authorizeJobApplicationAction('create');

        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        
        if (empty($projectIds)) {
            return redirect()->route('job-applications.index')
                ->with('error', '❌ غير مصرح لك بإنشاء طلب توظيف لأنك غير مرتبط بأي مشاريع.');
        }
        
        $departments = Department::orderBy('name')->get();
        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
        $jobTitles = JobTitle::orderBy('name')->get(); // ✅ جلب المسميات الوظيفية
        
        return view('job-applications.create', compact('departments', 'projects', 'jobTitles'));
    }


    /**
     * تخزين طلب جديد
     */
    public function store(Request $request)
    {
        $this->authorizeJobApplicationAction('create');

        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'national_id' => [
                'required',
                'string',
                'max:20',
                function ($attribute, $value, $fail) {
                    $exists = JobApplication::where('national_id', $value)
                        ->whereNull('deleted_at')
                        ->exists();
                    
                    if ($exists) {
                        $fail('رقم البطاقة "' . $value . '" مسجل مسبقاً في طلب موجود.');
                    }
                }
            ],
            'phone' => 'required|string|max:20',
            'personal_data.birth_date' => 'required|date',
            'personal_data.birth_place' => 'required|string|max:255',
            'personal_data.nationality' => 'required|string|max:100',
            'personal_data.has_meal' => 'required|in:0,1',
            'qualification_data.qualification' => 'required|string|max:255',
            'employment_data.department_id' => 'required|exists:departments,id',
            'employment_data.project_id' => 'required|exists:projects,id',
             'employment_data.job_title' => 'required|string|max:255',
            'employment_data.salary' => 'required|numeric|min:0',
            'employment_data.currency' => 'required|in:LYD,USD',
            'application_date' => 'required|date',
            'attachments' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ], [
            'personal_data.birth_date.required' => 'تاريخ الميلاد مطلوب',
            'personal_data.nationality.required' => 'الجنسية مطلوبة',
            'personal_data.has_meal.required' => 'تحديد الإعاشة مطلوب',
            'personal_data.has_meal.in' => 'قيمة الإعاشة غير صحيحة',
            'qualification_data.qualification.required' => 'المؤهل العلمي مطلوب',
            'employment_data.department_id.required' => 'القسم مطلوب',
            'employment_data.project_id.required' => 'المشروع مطلوب',
            'employment_data.job_title.required' => 'المسمى الوظيفي مطلوب', 
            'employment_data.salary.required' => 'الراتب المتوقع مطلوب',
            'employment_data.currency.required' => 'العملة مطلوبة',
            'attachments.mimes' => 'الملف يجب أن يكون من نوع: PDF, DOC, DOCX, JPG, PNG',
            'attachments.max' => 'حجم الملف لا يتجاوز 5 ميجابايت',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // ✅ التحقق من أن المشروع المختار مسموح للمستخدم
        if (!in_array($request->input('employment_data.project_id'), $projectIds)) {
            return redirect()->back()
                ->with('error', '❌ المشروع المختار غير مسموح لك.')
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $personalData = $this->normalizePersonalData($request->input('personal_data', []));
            $qualificationData = $request->input('qualification_data', []);
            $experienceData = $request->input('experience_data', []);
            $employmentData = $request->input('employment_data', []);
            $additionalData = $request->input('additional_data', []);
            
            if ($request->has('hobbies')) {
                $additionalData['hobbies'] = $request->input('hobbies', []);
            }

            $attachmentsData = [];
            if ($request->hasFile('attachments')) {
                $file = $request->file('attachments');
                $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
                $filePath = $file->storeAs('job_applications', $fileName, 'public');
                
                $attachmentsData = [
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $filePath,
                    'file_size' => $file->getSize(),
                    'file_type' => $file->getMimeType(),
                    'uploaded_at' => now()->toDateTimeString()
                ];
            }

            $application = JobApplication::create([
                'full_name' => $request->full_name,
                'national_id' => $request->national_id,
                'phone' => $request->phone,
                'email' => $request->email,
                'personal_data' => $personalData,
                'qualification_data' => $qualificationData,
                'experience_data' => $experienceData,
                'employment_data' => $employmentData,
                'additional_data' => $additionalData,
                'attachments' => !empty($attachmentsData) ? $attachmentsData : null,
                'department_id' => $employmentData['department_id'] ?? null,
                'project_id' => $employmentData['project_id'] ?? null,
                'status' => 'جديد',
                'application_date' => $request->application_date,
                'notes' => $request->notes,
            ]);

            DB::commit();

            return redirect()->route('job-applications.show', $application)
                ->with('success', '✅ تم حفظ طلب التوظيف بنجاح');

        } catch (\Exception $e) {
            DB::rollBack();
            
            if (isset($filePath) && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            
            return redirect()->back()
                ->with('error', '❌ حدث خطأ: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * عرض تفاصيل الطلب
     */
    public function show(JobApplication $jobApplication)
    {
        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        
        if (!in_array($jobApplication->project_id, $projectIds)) {
            return redirect()->route('job-applications.index')
                ->with('error', '❌ غير مصرح لك بعرض هذا الطلب.');
        }
        
        $departments = Department::orderBy('name')->get();
        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
        $shifts = Shift::orderBy('name')->get();
        $statuses = ['جديد', 'في انتظار المستندات', 'تم استلام المستندات', 'تم التعيين'];
        
        return view('job-applications.show', compact(
            'jobApplication', 
            'departments', 
            'projects',
            'shifts',
            'statuses'
        ));
    }

    /**
     * عرض نموذج التعديل
     */
   public function edit(JobApplication $jobApplication)
    {
        $this->authorizeJobApplicationAction('edit');

        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        
        if (!in_array($jobApplication->project_id, $projectIds)) {
            return redirect()->route('job-applications.index')
                ->with('error', '❌ غير مصرح لك بتعديل هذا الطلب.');
        }
        
        $departments = Department::orderBy('name')->get();
        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
        $shifts = Shift::orderBy('name')->get();
        $statuses = ['جديد', 'في انتظار المستندات', 'تم استلام المستندات', 'تم التعيين'];
        $jobTitles = JobTitle::orderBy('name')->get(); // ✅ جلب المسميات الوظيفية
        
        return view('job-applications.edit', compact(
            'jobApplication', 
            'departments',
            'projects',
            'shifts',
            'statuses',
            'jobTitles'
        ));
    }

    /**
     * تحديث الطلب
     */
    public function update(Request $request, JobApplication $jobApplication)
    {
        $this->authorizeJobApplicationAction('edit');

        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'employment_data.job_title' => 'required|string|max:255', 
            'personal_data.birth_date' => 'required|date',
            'personal_data.nationality' => 'required|string|max:100',
            'personal_data.has_meal' => 'required|in:0,1',
            'status' => 'required|in:جديد,في انتظار المستندات,تم استلام المستندات,تم التعيين',
            'attachments' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            $personalData = $this->normalizePersonalData($request->input('personal_data', []));
            $qualificationData = $request->input('qualification_data', []);
            $experienceData = $request->input('experience_data', []);
            $employmentData = $request->input('employment_data', []);
            $additionalData = $request->input('additional_data', []);
            
            $attachmentsData = $jobApplication->attachments;
            
            if ($request->hasFile('attachments')) {
                if (!empty($attachmentsData) && isset($attachmentsData['file_path'])) {
                    if (Storage::disk('public')->exists($attachmentsData['file_path'])) {
                        Storage::disk('public')->delete($attachmentsData['file_path']);
                    }
                }
                
                $file = $request->file('attachments');
                $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
                $filePath = $file->storeAs('job_applications', $fileName, 'public');
                
                $attachmentsData = [
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $filePath,
                    'file_size' => $file->getSize(),
                    'file_type' => $file->getMimeType(),
                    'uploaded_at' => now()->toDateTimeString()
                ];
            }

            $jobApplication->update([
                'full_name' => $request->full_name,
                'phone' => $request->phone,
                'email' => $request->email,
                'personal_data' => $personalData,
                'qualification_data' => $qualificationData,
                'experience_data' => $experienceData,
                'employment_data' => $employmentData,
                'additional_data' => $additionalData,
                'attachments' => !empty($attachmentsData) ? $attachmentsData : null,
                'status' => $request->status,
                'notes' => $request->notes,
                'department_id' => $request->input('employment_data.department_id') ?? null,
                'project_id' => $request->input('employment_data.project_id') ?? null,
                'shift_id' => $request->shift_id ?? null,
                'hire_date' => $request->hire_date,
            ]);

            DB::commit();

            return redirect()->route('job-applications.show', $jobApplication)
                ->with('success', '✅ تم تحديث طلب التوظيف بنجاح');

        } catch (\Exception $e) {
            DB::rollBack();
            
            if (isset($filePath) && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            
            return redirect()->back()
                ->with('error', '❌ حدث خطأ: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * حذف الطلب
     */
    public function destroy(JobApplication $jobApplication)
    {
        $this->authorizeJobApplicationAction('delete');

        /** @var User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();
        
        if (!in_array($jobApplication->project_id, $projectIds)) {
            return redirect()->route('job-applications.index')
                ->with('error', '❌ غير مصرح لك بحذف هذا الطلب.');
        }
        
        DB::beginTransaction();
        try {
            // حذف المستندات المرفوعة
            $documents = JobApplicationDocument::where('job_application_id', $jobApplication->id)->get();
            foreach ($documents as $doc) {
                if (Storage::disk('public')->exists($doc->file_path)) {
                    Storage::disk('public')->delete($doc->file_path);
                }
                $doc->delete();
            }
            
            // حذف الملف المرفق
            $attachments = $jobApplication->attachments;
            if (!empty($attachments) && isset($attachments['file_path'])) {
                if (Storage::disk('public')->exists($attachments['file_path'])) {
                    Storage::disk('public')->delete($attachments['file_path']);
                }
            }
            
            $jobApplication->delete();
            
            DB::commit();
            
            return redirect()->route('job-applications.index')
                ->with('success', '✅ تم حذف طلب التوظيف بنجاح');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', '❌ حدث خطأ أثناء الحذف: ' . $e->getMessage());
        }
    }

    /**
     * تغيير حالة الطلب مع التحقق من المستندات والشيفت وتاريخ التعيين
     */
    public function changeStatus(Request $request, JobApplication $jobApplication)
    {
        /** @var User $user */
        $user = Auth::user();
        
        $request->validate([
            'status' => 'required|in:جديد,في انتظار المستندات,تم استلام المستندات,تم التعيين'
        ]);

        // ✅ منع تغيير الحالة إلى "تم التعيين" بدون صلاحية
        if ($request->status == 'تم التعيين') {
            if (!$user->can('تعيين موظف')) {
                return redirect()->back()
                    ->with('error', '❌ غير مصرح لك بتغيير الحالة إلى "تم التعيين". هذه الصلاحية متاحة فقط لمدير الشؤون الإدارية.');
            }
            
            if (!$jobApplication->employee_id) {
                return redirect()->back()
                    ->with('error', '❌ لا يمكن التعيين بدون تحويل الطلب إلى موظف أولاً.');
            }
        }

        // ✅ عند "تم استلام المستندات" يجب التحقق من المستندات
        if ($request->status == 'تم استلام المستندات') {
            
            $hasDocuments = JobApplicationDocument::where('job_application_id', $jobApplication->id)->exists();
            
            if (!$hasDocuments) {
                return redirect()->back()
                    ->with('error', '❌ يجب رفع المستندات المطلوبة أولاً قبل تغيير الحالة إلى "تم استلام المستندات".');
            }
            
            $hasSignedDocument = JobApplicationDocument::where('job_application_id', $jobApplication->id)
                ->where('is_signed_by_manager', true)
                ->exists();
            
            if (!$hasSignedDocument) {
                return redirect()->back()
                    ->with('error', '❌ يجب أن يكون هناك مستند موقع من مدير المشروع لتأكيد استلام المستندات.');
            }
            
            $request->validate([
                'shift_id' => 'required|exists:shifts,id',
                'hire_date' => 'required|date',
            ]);
        }

        $updateData = ['status' => $request->status];
        
        if ($request->has('shift_id')) {
            $updateData['shift_id'] = $request->shift_id;
        }
        
        if ($request->has('hire_date')) {
            $updateData['hire_date'] = $request->hire_date;
        }

        $jobApplication->update($updateData);

        return redirect()->back()
            ->with('success', '✅ تم تغيير حالة الطلب إلى "' . $request->status . '"');
    }

    /**
     * رفع مستندات متعددة للطلب (دفعة واحدة)
     */
    public function uploadDocuments(Request $request, JobApplication $jobApplication)
    {
        $request->validate([
            'documents.*' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
            'documents' => 'required|array|min:1',
            'confirm_manager_sign' => 'required|accepted',
        ], [
            'documents.required' => 'يجب اختيار ملفات للرفع',
            'documents.min' => 'يجب رفع ملف واحد على الأقل',
            'documents.*.mimes' => 'الملف يجب أن يكون من نوع: PDF, DOC, DOCX, JPG, PNG',
            'documents.*.max' => 'حجم الملف لا يتجاوز 5 ميجابايت',
            'confirm_manager_sign.required' => 'يجب تأكيد توقيع مدير المشروع',
            'confirm_manager_sign.accepted' => 'يجب الموافقة على توقيع مدير المشروع',
        ]);

        DB::beginTransaction();
        try {
            $uploadedCount = 0;
            
            foreach ($request->file('documents') as $file) {
                $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
                $filePath = $file->storeAs('job_applications/documents/' . $jobApplication->id, $fileName, 'public');

                $documentType = $this->detectDocumentType($file->getClientOriginalName());

                JobApplicationDocument::create([
                    'job_application_id' => $jobApplication->id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $filePath,
                    'document_type' => $documentType,
                    'description' => null,
                    'is_signed' => false,
                    'is_signed_by_manager' => true,
                ]);

                $uploadedCount++;
            }

            // تغيير الحالة إلى "في انتظار المستندات" إذا كانت "جديد"
            if ($jobApplication->status == 'جديد') {
                $jobApplication->update(['status' => 'في انتظار المستندات']);
            }

            DB::commit();

            return redirect()->route('job-applications.show', $jobApplication)
                ->with('success', '✅ تم رفع ' . $uploadedCount . ' مستند بنجاح وتم تأكيد توقيع مدير المشروع');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', '❌ حدث خطأ أثناء رفع المستندات: ' . $e->getMessage());
        }
    }

    /**
     * تحديد نوع المستند تلقائياً من اسم الملف
     */
    private function detectDocumentType($fileName)
    {
        $fileNameLower = strtolower($fileName);
        
        if (str_contains($fileNameLower, 'طلب') || str_contains($fileNameLower, 'application') || str_contains($fileNameLower, 'استمارة')) {
            return 'application_form';
        } elseif (str_contains($fileNameLower, 'بطاقة') || str_contains($fileNameLower, 'id') || str_contains($fileNameLower, 'هوية')) {
            return 'id_copy';
        } elseif (str_contains($fileNameLower, 'صورة') || str_contains($fileNameLower, 'photo')) {
            return 'photo';
        } elseif (str_contains($fileNameLower, 'شهادة') || str_contains($fileNameLower, 'certificate') || str_contains($fileNameLower, 'مؤهل')) {
            return 'certificate';
        } elseif (str_contains($fileNameLower, 'خبرة') || str_contains($fileNameLower, 'experience')) {
            return 'experience';
        } elseif (str_contains($fileNameLower, 'عقد') || str_contains($fileNameLower, 'contract')) {
            return 'contract';
        } else {
            return 'other';
        }
    }

    /**
     * حذف مستند من الطلب
     */
    public function deleteDocument(JobApplicationDocument $document)
    {
        $this->authorizeJobApplicationAction('delete');

        DB::beginTransaction();
        try {
            if (Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }
            
            $document->delete();
            
            DB::commit();
            
            return redirect()->back()
                ->with('success', '✅ تم حذف المستند بنجاح');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', '❌ حدث خطأ: ' . $e->getMessage());
        }
    }

public function convertToEmployee(Request $request, JobApplication $jobApplication)
{
    /** @var User $user */
    $user = Auth::user();
    
    if (!$user->can('تعيين موظف')) {
        return redirect()->back()
            ->with('error', '❌ غير مصرح لك بتحويل الطلبات إلى موظفين.');
    }

    if ($jobApplication->status != 'تم استلام المستندات') {
        return redirect()->back()
            ->with('error', '❌ يجب أن تكون الحالة "تم استلام المستندات" للتحويل إلى موظف.');
    }

    if (!$jobApplication->shift_id || !$jobApplication->hire_date) {
        return redirect()->back()
            ->with('error', '❌ يجب إدخال الوردية وتاريخ التعيين قبل التحويل.');
    }

    DB::beginTransaction();
    try {
        $maritalStatusMap = [
            'اعزب' => 'single',
            'متزوج' => 'married',
            'مطلق' => 'divorced',
            'ارمل' => 'widowed',
        ];
        
        $maritalStatus = $jobApplication->getPersonalField('marital_status');
        $maritalStatus = $maritalStatusMap[$maritalStatus] ?? null;

        // ✅ إنشاء الموظف بدون رقم وظيفي
        $employee = Employee::create([
            'name' => $jobApplication->full_name,
            'phone' => $jobApplication->phone,
            'email' => $jobApplication->email,
            'department_id' => $jobApplication->department_id,
            'shift_id' => $jobApplication->shift_id,
            'project_id' => $jobApplication->project_id,
            'hire_date' => $jobApplication->hire_date,
            'id_number' => $jobApplication->national_id,
            'job_title' => $jobApplication->getEmploymentField('job_title'),
            'birth_date' => $jobApplication->getPersonalField('birth_date'),
            'address' => $jobApplication->getPersonalField('address'),
            'nationality' => $jobApplication->resolvedNationality(),
            'has_meal' => $jobApplication->hasMealAllowance(),
            'marital_status' => $maritalStatus,
            'currency' => $jobApplication->getEmploymentField('currency') ?? 'LYD',
            'base_salary' => $jobApplication->getEmploymentField('salary') ?? 0,
            'notes' => $jobApplication->notes,
            'employee_type' => 'normal',
            'work_status' => 'regular',
            'insured' => 'no',
            'annual_leaves' => 0,
            'job_number' => null, // ✅ مؤقتاً بدون رقم
            'is_active' => true,
            'has_contract' => false,
            'created_by' => Auth::id(),
        ]);

        // ✅ بعد الحفظ، نستخدم الـ ID الفعلي لتوليد الرقم الوظيفي
        $employee->job_number = 'EMP-' . str_pad($employee->id, 4, '0', STR_PAD_LEFT);
        $employee->save();

        $this->moveDocumentsToEmployee($jobApplication, $employee);

        $jobApplication->update([
            'employee_id' => $employee->id,
            'status' => 'تم التعيين',
        ]);

        DB::commit();

        return redirect()->route('employees.show', $employee)
            ->with('success', '✅ تم تعيين الموظف ونقل المستندات بنجاح');

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()
            ->with('error', '❌ حدث خطأ أثناء التحويل: ' . $e->getMessage());
    }
}

    /**
     * نقل المستندات من طلب التوظيف إلى الموظف
     */
    private function moveDocumentsToEmployee(JobApplication $jobApplication, Employee $employee)
    {
        $documents = JobApplicationDocument::where('job_application_id', $jobApplication->id)->get();
        
        foreach ($documents as $doc) {
            $oldPath = $doc->file_path;
            
            if (Storage::disk('public')->exists($oldPath)) {
                $newFileName = $employee->id . '_' . time() . '_' . basename($oldPath);
                $newPath = 'employees/documents/' . $employee->id . '/' . $newFileName;
                
                Storage::disk('public')->copy($oldPath, $newPath);
                
                EmployeeDocument::create([
                    'employee_id' => $employee->id,
                    'file_name' => $doc->file_name,
                    'file_path' => $newPath,
                    'type' => $doc->document_type,
                    'description' => $doc->description . ' (من طلب التوظيف)',
                ]);
            }
        }

        if ($jobApplication->signed_form_path) {
            $oldPath = $jobApplication->signed_form_path;
            
            if (Storage::disk('public')->exists($oldPath)) {
                $newFileName = $employee->id . '_signed_form_' . time() . '.pdf';
                $newPath = 'employees/documents/' . $employee->id . '/' . $newFileName;
                
                Storage::disk('public')->copy($oldPath, $newPath);
                
                EmployeeDocument::create([
                    'employee_id' => $employee->id,
                    'file_name' => 'استمارة التوظيف الموقعة',
                    'file_path' => $newPath,
                    'type' => 'contract',
                    'description' => 'استمارة طلب التوظيف الموقعة من المدير',
                ]);
            }
        }
    }

    /**
     * حذف الملف المرفق
     */
    public function deleteAttachment(JobApplication $jobApplication)
    {
        $this->authorizeJobApplicationAction('delete');

        DB::beginTransaction();
        try {
            $attachments = $jobApplication->attachments;
            
            if (empty($attachments) || !isset($attachments['file_path'])) {
                return redirect()->back()
                    ->with('error', '❌ لا يوجد ملف مرفق لحذفه');
            }
            
            if (Storage::disk('public')->exists($attachments['file_path'])) {
                Storage::disk('public')->delete($attachments['file_path']);
            }
            
            $jobApplication->update(['attachments' => null]);
            
            DB::commit();
            
            return redirect()->back()
                ->with('success', '✅ تم حذف الملف المرفق بنجاح');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', '❌ حدث خطأ: ' . $e->getMessage());
        }
    }

    /**
     * تحميل الملف المرفق
     */
    public function downloadAttachment(JobApplication $jobApplication)
    {
        $attachments = $jobApplication->attachments;
        
        if (empty($attachments) || !isset($attachments['file_path'])) {
            return redirect()->back()
                ->with('error', '❌ لا يوجد ملف مرفق للتحميل');
        }
        
        if (!Storage::disk('public')->exists($attachments['file_path'])) {
            return redirect()->back()
                ->with('error', '❌ الملف غير موجود في النظام');
        }
        
        return Storage::disk('public')->download(
            $attachments['file_path'],
            $attachments['file_name'] ?? 'file'
        );
    }

    /**
     * طباعة النموذج الورقي الفارغ
     */
    public function printEmptyForm()
    {
        $this->authorizeJobApplicationAction('print');

        return view('job-applications.empty-form');
    }

    /**
     * طباعة طلب التوظيف (بيانات المتقدم)
     */
    public function printApplication(JobApplication $jobApplication)
    {
        $this->authorizeJobApplicationAction('print');

        return view('job-applications.print', compact('jobApplication'));
    }

    /**
     * الحصول على بيانات الطلب للـ API
     */
    public function getEmployeeData($id)
    {
        $application = JobApplication::with(['department', 'project', 'shift'])->find($id);
        if (!$application) {
            return response()->json(['error' => 'غير موجود'], 404);
        }
        return response()->json($application);
    }

    private function normalizePersonalData(array $personalData): array
    {
        $nationality = trim((string) ($personalData['nationality'] ?? ''));
        if (in_array($nationality, ['أخرى', 'other'], true)) {
            $other = trim((string) ($personalData['nationality_other'] ?? ''));
            $personalData['nationality'] = $other !== '' ? $other : $nationality;
        }

        $personalData['has_meal'] = in_array((string) ($personalData['has_meal'] ?? '0'), ['1', 'yes', 'true'], true)
            ? '1'
            : '0';

        return $personalData;
    }

    private function authorizeJobApplicationAction(string $action): void
    {
        $ability = HrmsPermission::actionPermissionName('طلبات التوظيف', $action);
        $user = Auth::user();

        if (!$user || (!$user->can($ability) && !$user->can(HrmsPermission::ACTIONS[$action] ?? $action))) {
            abort(403, 'غير مصرح لك');
        }
    }
}