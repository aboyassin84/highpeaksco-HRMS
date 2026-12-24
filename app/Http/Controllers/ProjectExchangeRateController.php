<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectExchangeRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class ProjectExchangeRateController extends Controller
{
    /**
     * عرض قائمة أسعار الصرف للمشاريع التي يملك المستخدم صلاحية عليها.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $projectIds = $user->projects()->pluck('project_id')->toArray();

        $selectedMonth = $request->input('month', now()->format('Y-m'));

        if (! preg_match('/^\d{4}-\d{2}$/', $selectedMonth)) {
            $selectedMonth = now()->format('Y-m');
        }

        $rates = ProjectExchangeRate::whereIn('project_id', $projectIds)
            ->where('month', $selectedMonth)
            ->with(['project:id,name', 'creator:id,name'])
            ->orderBy('project_id')
            ->paginate(20);

        $projects = Project::whereIn('id', $projectIds)
            ->select('id', 'name')
            ->get();

        return view('exchange-rates', compact('rates', 'projects', 'selectedMonth'));
    }

    /**
     * التحقق من وجود سعر صرف مكرر (للاستخدام مع Ajax)
     */
    public function checkDuplicate(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'month'      => 'required|regex:/^\d{4}-\d{2}$/',
        ]);

        $user = Auth::user();
        
        if (! $user->projects()->where('project_id', $validated['project_id'])->exists()) {
            return response()->json(['exists' => false]);
        }

        $exists = ProjectExchangeRate::where('project_id', $validated['project_id'])
            ->where('month', $validated['month'])
            ->exists();

        return response()->json(['exists' => $exists]);
    }

    /**
     * حفظ سعر صرف جديد.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id'    => 'required|exists:projects,id',
            'month'         => 'required|regex:/^\d{4}-\d{2}$/',
            'exchange_rate' => 'required|numeric|min:0.01|max:1000',
            'notes'         => 'nullable|string|max:500',
        ]);

        $user = Auth::user();

        if (! $user->projects()->where('project_id', $validated['project_id'])->exists()) {
            return back()->with('error', 'ليس لديك صلاحية على هذا المشروع.');
        }

        $existingRate = ProjectExchangeRate::where('project_id', $validated['project_id'])
            ->where('month', $validated['month'])
            ->first();

        if ($existingRate) {
            return back()->with('error', 'يوجد بالفعل سعر صرف لهذا المشروع في الشهر المحدد. يمكنك تعديل السعر الحالي.');
        }

        try {
            ProjectExchangeRate::create([
                'project_id'    => $validated['project_id'],
                'month'         => $validated['month'],
                'exchange_rate' => $validated['exchange_rate'],
                'notes'         => $validated['notes'],
                'created_by'    => Auth::id(),
            ]);

            return back()->with('success', 'تم إضافة سعر الصرف بنجاح.');
        } catch (\Exception $e) {
            \Log::error('Error saving exchange rate: ' . $e->getMessage());
            return back()->with('error', 'حدث خطأ أثناء الحفظ. يرجى المحاولة لاحقًا.');
        }
    }

    /**
     * تحديث سعر صرف محدد.
     */
    public function update(Request $request, $id)
    {
        $rate = ProjectExchangeRate::findOrFail($id);

        $user = Auth::user();
        if (! $user->projects()->where('project_id', $rate->project_id)->exists()) {
            return back()->with('error', 'ليس لديك صلاحية لتعديل هذا السجل.');
        }

        $validated = $request->validate([
            'month'         => 'required|regex:/^\d{4}-\d{2}$/',
            'exchange_rate' => 'required|numeric|min:0.01|max:1000',
            'notes'         => 'nullable|string|max:500',
        ]);

        $existingRate = ProjectExchangeRate::where('project_id', $rate->project_id)
            ->where('month', $validated['month'])
            ->where('id', '!=', $id)
            ->first();

        if ($existingRate) {
            return back()->with('error', 'يوجد بالفعل سعر صرف لنفس المشروع في الشهر المحدد.');
        }

        try {
            $rate->update([
                'month'         => $validated['month'],
                'exchange_rate' => $validated['exchange_rate'],
                'notes'         => $validated['notes'],
            ]);

            return back()->with('success', 'تم تعديل سعر الصرف بنجاح.');
        } catch (\Exception $e) {
            \Log::error('Error updating exchange rate: ' . $e->getMessage());
            return back()->with('error', 'حدث خطأ أثناء التحديث. يرجى المحاولة لاحقًا.');
        }
    }

    /**
     * حذف سعر صرف محدد.
     */
    public function destroy($id)
    {
        $rate = ProjectExchangeRate::findOrFail($id);

        $user = Auth::user();
        if (! $user->projects()->where('project_id', $rate->project_id)->exists()) {
            return back()->with('error', 'ليس لديك صلاحية لحذف هذا السجل.');
        }

        $rate->delete();

        return back()->with('success', 'تم حذف سعر الصرف بنجاح.');
    }
}