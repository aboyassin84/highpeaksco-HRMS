<?php

namespace App\Http\Controllers;

use App\Models\HousingContract;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HousingController extends Controller
{
    public function index()
    {
        $contracts = HousingContract::where('end_date', '>=', now())
            ->orderBy('end_date', 'asc')
            ->get();

        return view('housing.index', compact('contracts'));
    }

    public function archive()
    {
        $expiredContracts = HousingContract::where('end_date', '<', now())
            ->orderBy('end_date', 'desc')
            ->get();

        return view('housing.archive', compact('expiredContracts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'monthly_rent' => 'required|numeric|min:0'
        ]);

        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);

        // حساب عدد الأشهر الكاملة (مع احتساب جزء الشهر كشهر كامل)
        $months = $start->diffInMonths($end, true);
        if ($start->copy()->addMonths($months)->lt($end)) {
            $months++;
        }

        $totalValue = $months * $request->monthly_rent;

        HousingContract::create([
            'name' => $request->name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'monthly_rent' => $request->monthly_rent,
            'total_value' => $totalValue,
        ]);

        return redirect()->route('housing.index')
            ->with('success', 'تم إضافة عقد السكن بنجاح');
    }

    // عند التجديد: إنشاء عقد جديد وليس تعديل القديم
    public function renew(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'monthly_rent' => 'required|numeric|min:0'
        ]);

        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);

        $months = $start->diffInMonths($end, true);
        if ($start->copy()->addMonths($months)->lt($end)) {
            $months++;
        }

        $totalValue = $months * $request->monthly_rent;

        HousingContract::create([
            'name' => $request->name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'monthly_rent' => $request->monthly_rent,
            'total_value' => $totalValue,
        ]);

        return redirect()->route('housing.index')
            ->with('success', 'تم تجديد عقد السكن بنجاح');
    }

    public function destroy($id)
    {
        $contract = HousingContract::findOrFail($id);
        $contract->delete();

        return redirect()->route('housing.index')
            ->with('success', 'تم حذف عقد السكن بنجاح');
    }
}