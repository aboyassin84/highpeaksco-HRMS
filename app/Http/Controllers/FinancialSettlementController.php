<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Project;
use App\Models\Department;
use App\Models\FinancialSettlement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FinancialSettlementController extends Controller
{
      public function index(Request $request)
    {
        // جلب المستخدم الحالي والمشاريع المسموح بها
        $user = Auth::user();
        $allowedProjectIds = $user->projects()->pluck('project_id')->toArray();
        
        // جلب المشاريع التي ينتمي إليها المستخدم لعرضها في الفلتر
        $projects = Project::whereIn('id', $allowedProjectIds)->get();
        
        // بناء استعلام جلب الموظفين الواصلين مع فلتر المشروع
        $arrivedQuery = Candidate::with(['project', 'department'])
            ->where('arrival_status', 'arrived');
            
        // تطبيق فلتر المشروع
        if ($request->filled('project_id') && $request->project_id != 'all') {
            $arrivedQuery->where('project_id', $request->project_id);
        } elseif (!empty($allowedProjectIds)) {
            // إذا لم يتم اختيار مشروع محدد، عرض فقط مشاريع المستخدم
            $arrivedQuery->whereIn('project_id', $allowedProjectIds);
        }
        
        $arrivedEmployees = $arrivedQuery->get();
        
        // جلب معرفات الموظفين الذين تم حسابهم بالفعل
        $settledIds = FinancialSettlement::where('is_settled', true)
            ->pluck('candidate_id')
            ->toArray();
        
        // جلب معرفات الموظفين الذين لديهم طلبات حساب معلقة
        $pendingIds = FinancialSettlement::where('is_settled', false)
            ->pluck('candidate_id')
            ->toArray();
        
        // جلب طلبات الحساب المعلقة مع فلتر المشروع
        $pendingQuery = FinancialSettlement::with(['candidate', 'candidate.project', 'candidate.department'])
            ->where('is_settled', false);
            
        if ($request->filled('project_id') && $request->project_id != 'all') {
            $pendingQuery->whereHas('candidate', function($q) use ($request) {
                $q->where('project_id', $request->project_id);
            });
        } elseif (!empty($allowedProjectIds)) {
            $pendingQuery->whereHas('candidate', function($q) use ($allowedProjectIds) {
                $q->whereIn('project_id', $allowedProjectIds);
            });
        }
        
        if ($request->filled('currency') && $request->currency != 'all') {
            $pendingQuery->where('currency', $request->currency);
        }
        $pendingSettlements = $pendingQuery->get();
        
        // جلب الطلبات المكتملة مع فلتر المشروع
        $settledQuery = FinancialSettlement::with(['candidate', 'candidate.project', 'candidate.department'])
            ->where('is_settled', true)
            ->orderBy('settled_at', 'desc');
            
        if ($request->filled('project_id') && $request->project_id != 'all') {
            $settledQuery->whereHas('candidate', function($q) use ($request) {
                $q->where('project_id', $request->project_id);
            });
        } elseif (!empty($allowedProjectIds)) {
            $settledQuery->whereHas('candidate', function($q) use ($allowedProjectIds) {
                $q->whereIn('project_id', $allowedProjectIds);
            });
        }
        
        if ($request->filled('currency') && $request->currency != 'all') {
            $settledQuery->where('currency', $request->currency);
        }
        $settledSettlements = $settledQuery->get();
        
        // فصل الموظفين الذين وصلوا إلى: في انتظار الحساب / تم الحساب
        $waitingEmployees = $arrivedEmployees->filter(function($emp) use ($settledIds, $pendingIds) {
            return !in_array($emp->id, $settledIds) && !in_array($emp->id, $pendingIds);
        });
        
        // حساب إجمالي المطلوب (الطلبات المعلقة)
        $totalPendingUsd = $pendingSettlements->where('currency', 'USD')->sum('amount');
        $totalPendingLyd = $pendingSettlements->where('currency', 'LYD')->sum('amount');
        
        // حساب إجمالي المسدد
        $totalSettledUsd = $settledSettlements->where('currency', 'USD')->sum('amount');
        $totalSettledLyd = $settledSettlements->where('currency', 'LYD')->sum('amount');
        
        // إحصائيات
        $stats = [
            'total_arrived' => $arrivedEmployees->count(),
            'waiting_count' => $waitingEmployees->count(),
            'pending_count' => $pendingSettlements->count(),
            'settled_count' => $settledSettlements->count(),
            'pending_amount_usd' => $totalPendingUsd,
            'pending_amount_lyd' => $totalPendingLyd,
            'total_amount_usd' => $totalSettledUsd,
            'total_amount_lyd' => $totalSettledLyd,
            'total_required_usd' => $totalPendingUsd,
            'total_required_lyd' => $totalPendingLyd,
        ];
        
        // الحصول على المشروع المحدد للفلتر
        $selectedProject = $request->filled('project_id') ? $request->project_id : 'all';
        $selectedCurrency = $request->filled('currency') ? $request->currency : 'all';
        
        return view('candidates.financial', compact(
            'waitingEmployees',
            'pendingSettlements',
            'settledSettlements',
            'projects',
            'stats',
            'selectedProject',
            'selectedCurrency'
        ));
    }
    
    
    public function store(Request $request)
{
    $request->validate([
        'candidate_id' => 'required|exists:candidates,id',
        'amount' => 'required|numeric|min:0',
        'description' => 'nullable|string|max:500',
        'currency' => 'nullable|string|in:USD,LYD',
    ]);
    
    $candidate = Candidate::find($request->candidate_id);
    
    $existing = FinancialSettlement::where('candidate_id', $request->candidate_id)
        ->where('is_settled', false)
        ->first();
        
    if ($existing) {
        return redirect()->back()->with('error', '⚠️ يوجد طلب حساب معلق لهذا الموظف بالفعل.');
    }
    
    // ✅ إنشاء وصف احترافي لمصاريف قدوم الموظف
    $description = $request->description;
    if (empty($description)) {
        $jobTitle = $candidate->job_title ?? 'موظف';
        $name = $candidate->name ?? '';
        $description = 'صرف مصاريف وصول ' . $jobTitle . ' - ' . $name;
    }
    
    $settlement = FinancialSettlement::create([
        'candidate_id' => $request->candidate_id,
        'amount' => $request->amount,
        'currency' => $request->currency ?? 'USD',
        'description' => $description,
        'created_by' => auth()->id(),
        'is_settled' => false,
    ]);
    
    return redirect()->route('financial.index')
        ->with('success', '✅ تم تقديم طلب صرف مصاريف وصول الموظف بنجاح.');
}
    
    public function update(Request $request, $id)
    {
        $settlement = FinancialSettlement::findOrFail($id);

        if ($settlement->is_settled) {
            return redirect()->back()->with('error', '⚠️ لا يمكن تعديل طلب مكتمل الصرف.');
        }

        $request->validate([
            'amount' => 'required|numeric|min:0',
            'currency' => 'nullable|string|in:USD,LYD',
            'description' => 'nullable|string|max:500',
        ]);

        $settlement->update([
            'amount' => $request->amount,
            'currency' => $request->currency ?? $settlement->currency ?? 'USD',
            'description' => $request->description,
        ]);

        return redirect()->route('financial.index')
            ->with('success', '✅ تم تعديل طلب الصرف بنجاح.');
    }

    public function settle(Request $request, $id)
    {
        $settlement = FinancialSettlement::findOrFail($id);
        
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'payment_reference' => 'nullable|string|max:255',
        ]);
        
        $settlement->update([
            'amount' => $request->amount,
            'payment_reference' => $request->payment_reference,
            'settled_at' => now(),
            'is_settled' => true,
            'settled_by' => auth()->id(),
        ]);
        
        return redirect()->route('financial.index')
            ->with('success', '✅ تم تأكيد السداد للمبلغ: ' . number_format($request->amount, 2) . ' ' . ($settlement->currency ?? 'USD'));
    }
    
    public function destroy($id)
    {
        $settlement = FinancialSettlement::findOrFail($id);
        
        if ($settlement->is_settled) {
            return redirect()->back()->with('error', '⚠️ لا يمكن حذف طلب مكتمل السداد.');
        }
        
        $settlement->delete();
        
        return redirect()->route('financial.index')
            ->with('success', '✅ تم حذف طلب الحساب بنجاح.');
    }
    
public function print(Request $request)
{
    // جلب المستخدم الحالي والمشاريع المسموح بها
    $user = Auth::user();
    $allowedProjectIds = $user->projects()->pluck('project_id')->toArray();
    
    // جلب فقط الطلبات غير المسددة (المستحقين) مع فلتر المشروع
    $settlementsQuery = FinancialSettlement::with(['candidate', 'candidate.project', 'candidate.department', 'createdBy', 'settledBy'])
        ->where('is_settled', false);
        
    // فلتر المشروع - تطبيق نفس الفلتر المستخدم في الصفحة الرئيسية
    $projectId = $request->input('project_id');
    if ($projectId && $projectId != 'all') {
        $settlementsQuery->whereHas('candidate', function($q) use ($projectId) {
            $q->where('project_id', $projectId);
        });
    } elseif (!empty($allowedProjectIds)) {
        // إذا لم يتم اختيار مشروع محدد، عرض فقط مشاريع المستخدم
        $settlementsQuery->whereHas('candidate', function($q) use ($allowedProjectIds) {
            $q->whereIn('project_id', $allowedProjectIds);
        });
    }
    
    // فلتر العملة
    $currency = $request->input('currency');
    if ($currency && $currency != 'all') {
        $settlementsQuery->where('currency', $currency);
    }
    
    $settlements = $settlementsQuery->orderBy('created_at', 'desc')->get();
    
    return view('candidates.print', compact('settlements'));
}
}