<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Project;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CandidateController extends Controller
{
    /**
     * تحديث status تلقائياً بناءً على الحالة الحالية
     * 
     * الأولوية:
     * 1. مرفوض (rejected)
     * 2. تم الوصول (arrived)
     * 3. موظف عائد (returning)
     * 4. في انتظار الوصول (waiting_arrival)
     * 5. تم القبول (accepted)
     * 6. عرض الوظيفة (pending) - الافتراضي
     */
    private function updateStatus(Candidate $candidate)
    {
        // 1. إذا كان مرفوض
        if ($candidate->offer_status == 'rejected') {
            $status = 'rejected';
        }
        // 2. إذا تم الوصول فعلياً
        elseif ($candidate->arrival_status == 'arrived') {
            $status = 'arrived';
        }
        // 3. إذا كان موظف عائد
        elseif ($candidate->candidate_type == 'returning') {
            $status = 'returning';
        }
        // 4. إذا كان العرض مقبول وله تاريخ وصول (في انتظار الوصول)
        elseif ($candidate->offer_status == 'accepted' && $candidate->expected_arrival_date) {
            $status = 'waiting_arrival';
        }
        // 5. إذا كان العرض مقبول فقط (تم القبول)
        elseif ($candidate->offer_status == 'accepted') {
            $status = 'accepted';
        }
        // 6. الحالة الافتراضية: عرض الوظيفة
        else {
            $status = 'pending';
        }
        
        // تحديث فقط إذا تغيرت القيمة
        if ($candidate->status != $status) {
            $candidate->update(['status' => $status]);
        }
        
        return $candidate;
    }

    /**
     * عرض قائمة المرشحين مع الفلاتر والإحصائيات
     */
    public function index(Request $request)
    {
        $query = Candidate::with(['project', 'department']);
        
        // ===== فلترة حسب التبويب (status أو offer_status أو arrival_status) =====
        $tab = $request->tab ?? 'all';
        
        if ($tab == 'pending') {
            // عرض الوظيفة: status = pending
            $query->where('status', 'pending');
        } 
        elseif ($tab == 'accepted') {
            // تم قبول العرض: offer_status = accepted وليس arrived وليس returning
            $query->where('offer_status', 'accepted')
                  ->where('status', '!=', 'arrived')
                  ->where('status', '!=', 'returning');
        } 
        elseif ($tab == 'waiting_arrival') {
            // في انتظار الوصول: offer_status = accepted و arrival_status = pending و expected_arrival_date موجود
            $query->where('offer_status', 'accepted')
                  ->where('arrival_status', 'pending')
                  ->whereNotNull('expected_arrival_date');
        } 
        elseif ($tab == 'arrived') {
            // تم الوصول: arrival_status = arrived
            $query->where('arrival_status', 'arrived');
        } 
        elseif ($tab == 'rejected') {
            // مرفوض: offer_status = rejected
            $query->where('offer_status', 'rejected');
        } 
        elseif ($tab == 'returning') {
            // موظف عائد: candidate_type = returning
            $query->where('candidate_type', 'returning');
        }
        // else: all - لا نضيف أي فلتر
        
        // ===== فلاتر إضافية =====
        // فلترة حسب النوع (جديد / عائد)
        if ($request->filled('candidate_type') && $request->candidate_type != 'all') {
            $query->where('candidate_type', $request->candidate_type);
        }
        
        // فلترة حسب حالة العرض (offer_status)
        if ($request->filled('offer_status') && $request->offer_status != 'all') {
            $query->where('offer_status', $request->offer_status);
        }
        
        // فلترة حسب حالة الوصول (arrival_status)
        if ($request->filled('arrival_status') && $request->arrival_status != 'all') {
            $query->where('arrival_status', $request->arrival_status);
        }
        
        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $query->where(function ($q) use ($projectIds) {
            $q->whereIn('project_id', $projectIds)
              ->orWhereNull('project_id');
        });

        // فلترة حسب المشروع
        if ($request->filled('project_id') && $request->project_id != 'all'
            && in_array((int) $request->project_id, array_map('intval', $projectIds))) {
            $query->where('project_id', $request->project_id);
        }
        
        // فلترة حسب العملة
        if ($request->filled('currency') && $request->currency != 'all' && $request->currency != '') {
            $query->where('currency', $request->currency);
        }
        
        // فلترة تاريخ الإنشاء من
        if ($request->filled('created_from')) {
            $query->whereDate('created_at', '>=', $request->created_from);
        }
        
        // فلترة تاريخ الإنشاء إلى
        if ($request->filled('created_to')) {
            $query->whereDate('created_at', '<=', $request->created_to);
        }
        
        // فلترة تاريخ الوصول من
        if ($request->filled('date_from')) {
            $query->whereDate('expected_arrival_date', '>=', $request->date_from);
        }
        
        // فلترة تاريخ الوصول إلى
        if ($request->filled('date_to')) {
            $query->whereDate('expected_arrival_date', '<=', $request->date_to);
        }
        
        // ===== جلب النتائج المفلترة =====
        $candidates = $query->latest()->get();
        
        // ===== إحصائيات تعتمد على الفلتر الحالي (وليس كل المرشحين) =====
        $filteredCandidates = $candidates;
        
        $stats = [
            'total' => $filteredCandidates->count(),
            'pending' => $filteredCandidates->where('status', 'pending')->count(),
            'accepted' => $filteredCandidates->filter(function ($c) {
                return $c->offer_status == 'accepted' && $c->status != 'arrived' && $c->status != 'returning';
            })->count(),
            'waiting_arrival' => $filteredCandidates->filter(function ($c) {
                return $c->offer_status == 'accepted' && $c->arrival_status == 'pending' && $c->expected_arrival_date;
            })->count(),
            'arrived' => $filteredCandidates->where('arrival_status', 'arrived')->count(),
            'rejected' => $filteredCandidates->where('offer_status', 'rejected')->count(),
            'returning' => $filteredCandidates->where('candidate_type', 'returning')->count(),
            'new' => $filteredCandidates->where('candidate_type', 'new')->count(),
        ];
        
        // ===== إحصائيات العملات (للمرشحين المفلترين) =====
        $currencyStats = [
            'usd_total' => $filteredCandidates->where('currency', 'USD')->sum('expected_salary'),
            'lyd_total' => $filteredCandidates->where('currency', 'LYD')->sum('expected_salary'),
            'usd_count' => $filteredCandidates->where('currency', 'USD')->count(),
            'lyd_count' => $filteredCandidates->where('currency', 'LYD')->count(),
        ];
        
        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
        $departments = Department::all();

        return view('candidates.index', compact(
            'candidates', 
            'projects', 
            'departments', 
            'stats', 
            'tab',
            'currencyStats'
        ));
    }

    /**
     * حفظ مرشح جديد
     */
    public function store(Request $request)
    {
        $rules = [
            'candidate_type' => 'required|in:new,returning',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'passport_number' => 'nullable|string|max:50',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'project_id' => 'nullable|exists:projects,id',
            'department_id' => 'nullable|exists:departments,id',
        ];

        if ($request->candidate_type == 'new') {
            $rules['job_title'] = 'nullable|string|max:255';
            $rules['expected_salary'] = 'nullable|numeric';
            $rules['currency'] = 'nullable|string|in:USD,LYD';
            $rules['source'] = 'nullable|string|max:255';
            $rules['referred_by'] = 'nullable|string|max:255';
            $rules['cv'] = 'nullable|file|mimes:pdf,doc,docx|max:5120';
            $rules['notes'] = 'nullable|string';
        }

        if ($request->candidate_type == 'returning') {
            $rules['old_employee_id'] = 'required|string|max:255';
            $rules['expected_arrival_date'] = 'required|date';
        }

        $request->validate($rules);

        $data = $request->except(['cv', 'photo']);
        
        $data['offer_status'] = 'accepted';
        $data['arrival_status'] = 'pending';
        
        // معالجة رفع الصورة
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('candidate_photos', 'public');
            $data['photo'] = $path;
        }
        
        if ($request->candidate_type == 'new') {
            $data['status'] = 'pending';
            $data['offer_status'] = 'pending';
            
            if ($request->hasFile('cv')) {
                $path = $request->file('cv')->store('cvs', 'public');
                $data['cv_path'] = $path;
            }
        } else {
            $data['status'] = 'returning';
            $data['offer_status'] = 'accepted';
            $data['expected_arrival_date'] = $request->expected_arrival_date;
            
            $data['job_title'] = $data['job_title'] ?? null;
            $data['expected_salary'] = $data['expected_salary'] ?? null;
            $data['currency'] = $data['currency'] ?? 'USD';
            $data['source'] = $data['source'] ?? 'موظف عائد من إجازة';
            $data['referred_by'] = $data['referred_by'] ?? null;
            $data['notes'] = $data['notes'] ?? 'موظف عائد من إجازة - رقم الموظف: ' . $request->old_employee_id;
        }

        $candidate = Candidate::create($data);
        $this->updateStatus($candidate);

        return redirect()->route('candidates.index')
            ->with('success', $request->candidate_type == 'new' 
                ? '✅ تم إضافة المرشح الجديد بنجاح!' 
                : '✅ تم إضافة الموظف العائد من الإجازة بنجاح!');
    }

    /**
     * عرض صفحة التعديل
     */
    public function edit(Candidate $candidate)
    {
        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        if ($candidate->project_id && !in_array((int) $candidate->project_id, array_map('intval', $projectIds))) {
            abort(403);
        }
        $projects = Project::whereIn('id', $projectIds)->orderBy('name')->get();
        $departments = Department::all();
        return view('candidates.edit', compact('candidate', 'projects', 'departments'));
    }

    /**
     * تحديث بيانات المرشح
     */
    public function update(Request $request, Candidate $candidate)
    {
        $rules = [
            'candidate_type' => 'required|in:new,returning',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'passport_number' => 'nullable|string|max:50',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'project_id' => 'nullable|exists:projects,id',
            'department_id' => 'nullable|exists:departments,id',
            'job_title' => 'nullable|string|max:255',
            'expected_salary' => 'nullable|numeric',
            'currency' => 'nullable|string|in:USD,LYD',
            'source' => 'nullable|string|max:255',
            'referred_by' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'cv' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
            'offer_status' => 'nullable|in:pending,accepted,rejected',
            'status' => 'nullable|string|in:pending,accepted,waiting_arrival,arrived,rejected,returning',
            'expected_arrival_date' => 'nullable|date',
            'old_employee_id' => 'nullable|string|max:255',
            'rejection_reason' => 'nullable|string',
            'arrival_status' => 'nullable|in:pending,arrived',
        ];

        $request->validate($rules);

        $data = $request->except(['cv', 'photo', '_token', '_method']);

        // معالجة رفع صورة جديدة
        if ($request->hasFile('photo')) {
            if ($candidate->photo) {
                Storage::disk('public')->delete($candidate->photo);
            }
            $path = $request->file('photo')->store('candidate_photos', 'public');
            $data['photo'] = $path;
        }

        // معالجة السيرة الذاتية
        if ($request->hasFile('cv')) {
            if ($candidate->cv_path) {
                Storage::disk('public')->delete($candidate->cv_path);
            }
            $path = $request->file('cv')->store('cvs', 'public');
            $data['cv_path'] = $path;
        }

        if ($request->candidate_type == 'returning' && empty($data['old_employee_id'])) {
            $data['old_employee_id'] = $data['old_employee_id'] ?? 'EMP-' . str_pad($candidate->id, 5, '0', STR_PAD_LEFT);
        }

        if ($request->candidate_type == 'new') {
            $data['old_employee_id'] = null;
        }

        if ($request->filled('offer_status')) {
            if ($request->offer_status == 'accepted') {
                $data['status'] = 'accepted';
            } elseif ($request->offer_status == 'rejected') {
                $data['status'] = 'rejected';
                $data['rejection_reason'] = $request->rejection_reason ?? 'تم رفض العرض';
            } elseif ($request->offer_status == 'pending' && $candidate->status == 'accepted') {
                $data['status'] = 'pending';
            }
        }

        if ($request->filled('expected_arrival_date')) {
            $data['status'] = 'waiting_arrival';
        }

        if ($request->filled('arrival_status') && $request->arrival_status == 'arrived') {
            $data['status'] = 'arrived';
        }

        $candidate->update($data);
        $this->updateStatus($candidate);

        return redirect()->route('candidates.index')
            ->with('success', '✅ تم تحديث بيانات المرشح بنجاح!');
    }

    /**
     * تحديث حالة العرض فقط (قبول/رفض)
     */
    public function updateOfferStatus(Request $request, Candidate $candidate)
    {
        $request->validate([
            'offer_status' => 'required|in:accepted,rejected',
            'rejection_reason' => 'required_if:offer_status,rejected|nullable|string',
        ]);

        $candidate->update([
            'offer_status' => $request->offer_status,
            'rejection_reason' => $request->rejection_reason,
        ]);
        
        $this->updateStatus($candidate);

        $message = $request->offer_status === 'accepted' 
            ? '✅ تم قبول العرض بنجاح!' 
            : '❌ تم رفض العرض.';

        return redirect()->route('candidates.index')
            ->with('success', $message);
    }

    /**
     * تحديث تاريخ الوصول المتوقع
     */
    public function updateArrivalDate(Request $request, Candidate $candidate)
    {
        $request->validate([
            'expected_arrival_date' => 'required|date',
        ]);

        $candidate->update([
            'expected_arrival_date' => $request->expected_arrival_date,
        ]);
        
        $this->updateStatus($candidate);

        return redirect()->route('candidates.index')
            ->with('success', '📅 تم تحديد تاريخ الوصول المتوقع: ' . \Carbon\Carbon::parse($request->expected_arrival_date)->format('Y/m/d'));
    }

    /**
     * تأكيد وصول المرشح
     */
    public function markArrived(Candidate $candidate)
    {
        if (!$candidate->expected_arrival_date) {
            return redirect()->route('candidates.index')
                ->with('error', '⚠️ يجب تحديد تاريخ الوصول المتوقع أولاً.');
        }

        if (\Carbon\Carbon::parse($candidate->expected_arrival_date)->isFuture()) {
            return redirect()->route('candidates.index')
                ->with('error', '⚠️ لا يمكن تأكيد الوصول قبل التاريخ المحدد. التاريخ المتوقع: ' . \Carbon\Carbon::parse($candidate->expected_arrival_date)->format('d/m/Y'));
        }

        if ($candidate->arrival_status === 'arrived') {
            return redirect()->route('candidates.index')
                ->with('error', '⚠️ هذا المرشح تم تأكيد وصوله بالفعل.');
        }

        $candidate->update([
            'arrival_status' => 'arrived',
        ]);
        
        $this->updateStatus($candidate);

        return redirect()->route('candidates.index')
            ->with('success', '🚀 تم تأكيد وصول المرشح: ' . $candidate->name);
    }

    /**
     * تحويل المرشح إلى موظف عائد
     */
    public function convertToReturning(Request $request, Candidate $candidate)
    {
        $request->validate([
            'old_employee_id' => 'required|string|max:255',
            'expected_arrival_date' => 'required|date',
        ]);

        $candidate->update([
            'candidate_type' => 'returning',
            'old_employee_id' => $request->old_employee_id,
            'expected_arrival_date' => $request->expected_arrival_date,
            'offer_status' => 'accepted',
            'arrival_status' => 'pending',
            'source' => $candidate->source ?? 'تم التحويل إلى موظف عائد',
            'notes' => ($candidate->notes ? $candidate->notes . ' | ' : '') . 'تم التحويل إلى موظف عائد في ' . now()->format('Y/m/d'),
        ]);
        
        $this->updateStatus($candidate);

        return redirect()->route('candidates.index')
            ->with('success', '✅ تم تحويل المرشح "' . $candidate->name . '" إلى موظف عائد بنجاح!');
    }

    /**
     * تحويل الموظف العائد إلى مرشح جديد
     */
    public function convertToNew(Request $request, Candidate $candidate)
    {
        $candidate->update([
            'candidate_type' => 'new',
            'old_employee_id' => null,
            'offer_status' => 'pending',
            'arrival_status' => 'pending',
            'expected_arrival_date' => null,
            'notes' => ($candidate->notes ? $candidate->notes . ' | ' : '') . 'تم التحويل إلى مرشح جديد في ' . now()->format('Y/m/d'),
        ]);
        
        $this->updateStatus($candidate);

        return redirect()->route('candidates.index')
            ->with('success', '✅ تم تحويل الموظف "' . $candidate->name . '" إلى مرشح جديد بنجاح!');
    }

    /**
     * توليد عرض وظيفي وطباعته
     */
    public function generateOffer(Candidate $candidate)
    {
        if (!$candidate->offer_number) {
            $candidate->update([
                'offer_number' => Candidate::generateOfferNumber(),
                'offer_date' => now(),
            ]);
        }
        return view('candidates.offer', compact('candidate'));
    }

    /**
     * حذف المرشح
     */
    public function destroy(Candidate $candidate)
    {
        if ($candidate->cv_path) {
            Storage::disk('public')->delete($candidate->cv_path);
        }
        
        if ($candidate->photo) {
            Storage::disk('public')->delete($candidate->photo);
        }
        
        $candidate->delete();
        
        return redirect()->route('candidates.index')
            ->with('success', 'تم حذف المرشح بنجاح!');
    }
    
    /**
     * طباعة إجراءات وصول الموظف
     */
    public function arrivalPrint(Candidate $candidate)
    {
        return view('candidates.candidate_arrival_print', compact('candidate'));
    }
}