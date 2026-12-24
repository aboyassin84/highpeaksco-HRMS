<?php

namespace App\Http\Controllers;

use App\Models\Penalty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PenaltyController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'rule_type' => 'required|in:single_late,cumulative_late',
            'type' => 'required|in:percentage,fixed,day_deduction',
            'value' => 'required|numeric|min:0',
            'late_threshold' => 'required|numeric|min:0',
            'late_count' => 'required_if:rule_type,cumulative_late|nullable|integer|min:1|max:10',
            'description' => 'nullable|string',
        ]);

        $data = $request->only(['name', 'rule_type', 'type', 'value', 'late_threshold', 'late_count', 'description']);
        Penalty::create($data);

        Log::info('Penalty created', $data);

        return redirect()->route('settings.index')->with('success', 'تم إضافة قاعدة الجزاء بنجاح');
    }

    public function update(Request $request, Penalty $penalty)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'rule_type' => 'required|in:single_late,cumulative_late',
            'type' => 'required|in:percentage,fixed,day_deduction',
            'value' => 'required|numeric|min:0',
            'late_threshold' => 'required|numeric|min:0',
            'late_count' => 'required_if:rule_type,cumulative_late|nullable|integer|min:1|max:10',
            'description' => 'nullable|string',
        ]);

        $data = $request->only(['name', 'rule_type', 'type', 'value', 'late_threshold', 'late_count', 'description']);
        $penalty->update($data);

        Log::info('Penalty updated', $data);

        return redirect()->route('settings.index')->with('success', 'تم تعديل قاعدة الجزاء بنجاح');
    }

    public function destroy(Penalty $penalty)
    {
        $penalty->delete();

        Log::info('Penalty deleted', ['id' => $penalty->id, 'name' => $penalty->name]);

        return redirect()->route('settings.index')->with('success', 'تم حذف قاعدة الجزاء بنجاح');
    }
}