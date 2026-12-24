<?php
// app/Http/Controllers/EmergencyContactController.php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeEmergencyContact;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmergencyContactController extends Controller
{
    /**
     * صفحة اختيار المشروع والموظف (بالدولار فقط)
     */
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();

        if (empty($projectIds)) {
            return redirect()->route('employees.index')
                ->with('error', 'غير مصرح لك بعرض هذه الصفحة 🚫');
        }

        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();

        $selectedProjectId = $request->get('project_id');
        $employees = collect();

        if ($selectedProjectId && in_array($selectedProjectId, $projectIds)) {
            // ✅ الموظفين النشطين بالدولار فقط
            $employees = Employee::with(['department', 'emergencyContact'])
                ->where('project_id', $selectedProjectId)
                ->where('is_active', true)
                ->where('currency', 'USD')
                ->orderBy('name')
                ->get();
        }

        return view('emergency-contacts.index', compact(
            'projects',
            'employees',
            'selectedProjectId'
        ));
    }

 public function show(Request $request, Employee $employee)
{
    /** @var \App\Models\User $user */
    $user = Auth::user();
    $projectIds = $user->projects()->pluck('project_id')->toArray();

    if (empty($projectIds) || !in_array($employee->project_id, $projectIds)) {
        return redirect()->route('emergency-contacts.index')
            ->with('error', 'غير مصرح لك بعرض هذا الموظف 🚫');
    }

    if ($employee->currency !== 'USD') {
        return redirect()->route('emergency-contacts.index')
            ->with('error', 'هذا النموذج مخصص للموظفين بالدولار فقط 🚫');
    }

    $employee->load(['department', 'project', 'emergencyContact']);

    $contact = $employee->emergencyContact; // ممكن يكون null
    $canPrint = true; // ✅ الطباعة متاحة دائماً (فارغ أو مملوء)

    $governorates = [
        'القاهرة','الجيزة','الإسكندرية','الدقهلية','الشرقية','المنوفية',
        'القليوبية','البحيرة','الغربية','بورسعيد','دمياط','الإسماعيلية',
        'السويس','كفر الشيخ','الفيوم','بني سويف','المنيا','أسيوط','سوهاج',
        'قنا','الأقصر','أسوان','البحر الأحمر','الوادي الجديد','مطروح',
        'شمال سيناء','جنوب سيناء',
    ];

    return view('emergency-contacts.show', compact(
        'employee',
        'contact',
        'governorates',
        'canPrint'
    ));
}

    /**
     * حفظ / تحديث بيانات الطوارئ
     */
    public function save(Request $request, Employee $employee)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();

        if (empty($projectIds) || !in_array($employee->project_id, $projectIds)) {
            return redirect()->route('emergency-contacts.index')
                ->with('error', 'غير مصرح لك بتعديل هذا الموظف 🚫');
        }

        if ($employee->currency !== 'USD') {
            return redirect()->route('emergency-contacts.index')
                ->with('error', 'هذا النموذج مخصص للموظفين بالدولار فقط 🚫');
        }

        $validated = $request->validate([
            'egypt_address'            => 'nullable|string|max:255',
            'egypt_governorate'        => 'nullable|string|max:100',
            'egypt_city'               => 'nullable|string|max:100',
            'phone_1'                  => 'nullable|string|max:20',
            'phone_1_relation'         => 'nullable|string|max:50',
            'phone_2'                  => 'nullable|string|max:20',
            'phone_2_relation'         => 'nullable|string|max:50',
            'contact_person_name'      => 'nullable|string|max:255',
            'contact_person_relation'  => 'nullable|string|max:50',
            'contact_person_phone'     => 'nullable|string|max:20',
            'has_chronic_diseases'     => 'boolean',
            'chronic_diseases_details' => 'nullable|string',
            'has_allergies'            => 'boolean',
            'allergies_details'        => 'nullable|string',
            'had_previous_surgery'     => 'boolean',
            'surgery_details'          => 'nullable|string',
            'blood_type'               => 'nullable|string|max:10',
            'takes_medications'        => 'boolean',
            'medications_details'      => 'nullable|string',
            'notes'                    => 'nullable|string',
        ]);

        $validated['has_chronic_diseases'] = $request->boolean('has_chronic_diseases');
        $validated['has_allergies']        = $request->boolean('has_allergies');
        $validated['had_previous_surgery'] = $request->boolean('had_previous_surgery');
        $validated['takes_medications']    = $request->boolean('takes_medications');

        $contact = EmployeeEmergencyContact::firstOrNew([
            'employee_id' => $employee->id,
        ]);

        $contact->fill($validated);

        if (!$contact->exists) {
            $contact->created_by = Auth::id();
        }
        $contact->updated_by = Auth::id();
        $contact->save();

        return redirect()->route('emergency-contacts.show', $employee->id)
            ->with('success', '✅ تم حفظ بيانات الطوارئ بنجاح');
    }

    /**
     * طباعة النموذج
     */
    public function print(Request $request, Employee $employee)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();

        if (empty($projectIds) || !in_array($employee->project_id, $projectIds)) {
            return redirect()->route('emergency-contacts.index')
                ->with('error', 'غير مصرح لك بعرض هذا الموظف 🚫');
        }

        if ($employee->currency !== 'USD') {
            return redirect()->route('emergency-contacts.index')
                ->with('error', 'هذا النموذج مخصص للموظفين بالدولار فقط 🚫');
        }

        $employee->load(['department', 'project', 'emergencyContact']);
        $contact = $employee->emergencyContact;

        return view('emergency-contacts.print', compact('employee', 'contact'));
    }
}