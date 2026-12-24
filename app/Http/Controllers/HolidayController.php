<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;

class HolidayController extends Controller
{
    /**
     * عرض صفحة إدارة الإجازات الرسمية
     */
    public function index()
    {
        $holidays = Holiday::all();
        return view('holidays', compact('holidays'));
    }

    /**
     * تخزين إجازة رسمية جديدة
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date|unique:holidays,date',
        ]);

        try {
            Holiday::create($request->only(['name', 'date']));
            return Redirect::route('holidays.index')->with('success', 'تم إضافة الإجازة الرسمية بنجاح');
        } catch (\Exception $e) {
            Log::error('فشل في تخزين الإجازة الرسمية', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()->with('error', 'حدث خطأ أثناء إضافة الإجازة الرسمية');
        }
    }

    /**
     * تعديل إجازة رسمية موجودة
     */
    public function update(Request $request, Holiday $holiday)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date|unique:holidays,date,' . $holiday->id,
        ]);

        try {
            $holiday->update($request->only(['name', 'date']));
            return Redirect::route('holidays.index')->with('success', 'تم تعديل الإجازة الرسمية بنجاح');
        } catch (\Exception $e) {
            Log::error('فشل في تعديل الإجازة الرسمية', [
                'holiday_id' => $holiday->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()->with('error', 'حدث خطأ أثناء تعديل الإجازة الرسمية');
        }
    }

    /**
     * حذف إجازة رسمية
     */
    public function destroy(Holiday $holiday)
    {
        try {
            $holiday->delete();
            return Redirect::route('holidays.index')->with('success', 'تم حذف الإجازة الرسمية بنجاح');
        } catch (\Exception $e) {
            Log::error('فشل في حذف الإجازة الرسمية', [
                'holiday_id' => $holiday->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Redirect::back()->with('error', 'حدث خطأ أثناء حذف الإجازة الرسمية');
        }
    }
}