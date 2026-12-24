<?php

namespace App\Http\Controllers;

use App\Models\BusContract;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BusController extends Controller
{
    public function index()
    {
        $projectIds = Auth::user()->projects()->pluck('project_id')->toArray();
        $projects = Project::whereIn('id', $projectIds)
            ->withCount([
            'busContracts as active_buses_count' => function ($query) {
                $query->whereIn('id', function($subQuery) {
                    $subQuery->selectRaw('MAX(id)')
                             ->from('bus_contracts')
                             ->where('end_date', '>=', now())
                             ->groupBy('name');
                });
            }
        ])->orderBy('name')->get();

        $contracts = BusContract::with('project')
            ->whereIn('project_id', $projectIds)
            ->where('end_date', '>=', now())
            ->orderBy('name')
            ->orderBy('end_date', 'desc')
            ->get();

        return view('buses.index', compact('projects', 'contracts'));
    }

    public function archive()
    {
        $expiredContracts = BusContract::with('project')
            ->where('end_date', '<', now())
            ->orderBy('end_date', 'desc')
            ->get();

        return view('buses.archive', compact('expiredContracts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'required|exists:projects,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'monthly_rent' => 'required|numeric|min:0',
            'driver_name' => 'nullable|string|max:255',
            'driver_phone' => 'nullable|string|max:20'
        ]);

        $hasPreviousContracts = BusContract::where('name', $request->name)->exists();

        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
        $months = $start->diffInMonths($end, true);
        if ($start->copy()->addMonths($months)->lt($end)) {
            $months++;
        }
        $totalValue = $months * $request->monthly_rent;

        BusContract::create([
            'name' => $request->name,
            'project_id' => $request->project_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'monthly_rent' => $request->monthly_rent,
            'total_value' => $totalValue,
            'driver_name' => $request->driver_name,
            'driver_phone' => $request->driver_phone,
        ]);

        $message = $hasPreviousContracts ? 'تم تجديد عقد الباص بنجاح' : 'تم إضافة عقد باص جديد بنجاح';

        return redirect()->route('buses.index')
            ->with('success', $message);
    }

    public function update(Request $request, $id)
    {
        $contract = BusContract::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'required|exists:projects,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'monthly_rent' => 'required|numeric|min:0',
            'driver_name' => 'nullable|string|max:255',
            'driver_phone' => 'nullable|string|max:20'
        ]);

        // التحقق إذا كان العقد هو الأحدث
        $latestContract = BusContract::where('name', $contract->name)
            ->where('end_date', '>=', now())
            ->orderBy('end_date', 'desc')
            ->first();

        if (!$latestContract || $latestContract->id != $contract->id) {
            return redirect()->back()
                ->with('error', 'لا يمكن تعديل عقد قديم، يمكنك فقط تعديل العقد الأحدث');
        }

        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
        $months = $start->diffInMonths($end, true);
        if ($start->copy()->addMonths($months)->lt($end)) {
            $months++;
        }
        $totalValue = $months * $request->monthly_rent;

        $contract->update([
            'name' => $request->name,
            'project_id' => $request->project_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'monthly_rent' => $request->monthly_rent,
            'total_value' => $totalValue,
            'driver_name' => $request->driver_name,
            'driver_phone' => $request->driver_phone,
        ]);

        return redirect()->route('buses.index')
            ->with('success', 'تم تعديل عقد الباص بنجاح');
    }

    
    public function renew(Request $request, $id)
    {
        $oldContract = BusContract::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'required|exists:projects,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'monthly_rent' => 'required|numeric|min:0',
            'driver_name' => 'nullable|string|max:255',
            'driver_phone' => 'nullable|string|max:20'
        ]);

        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
        $months = $start->diffInMonths($end, true);
        if ($start->copy()->addMonths($months)->lt($end)) {
            $months++;
        }
        $totalValue = $months * $request->monthly_rent;

        BusContract::create([
            'name' => $request->name,
            'project_id' => $request->project_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'monthly_rent' => $request->monthly_rent,
            'total_value' => $totalValue,
            'driver_name' => $request->driver_name,
            'driver_phone' => $request->driver_phone,
        ]);

        return redirect()->route('buses.index')
            ->with('success', 'تم تجديد عقد الباص بنجاح');
    }

    public function destroy($id)
    {
        $contract = BusContract::findOrFail($id);
        
        if ($contract->end_date < now()) {
            return redirect()->route('buses.archive')
                ->with('error', 'لا يمكن حذف عقد منتهي من الأرشيف');
        }

        $contract->delete();

        return redirect()->route('buses.index')
            ->with('success', 'تم حذف عقد الباص بنجاح');
    }
}