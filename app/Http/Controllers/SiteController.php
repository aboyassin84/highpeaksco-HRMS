<?php

namespace App\Http\Controllers;

use App\Models\Site;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index()
    {
        $sites = Site::all();
        return view('sites', compact('sites'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:sites',
            'description' => 'nullable|string',
        ]);

        Site::create($request->all());
        return redirect()->route('sites.index')->with('success', 'تم إضافة الموقع بنجاح');
    }

    public function update(Request $request, Site $site)
    {
        $request->validate([
            'name' => 'required|string|unique:sites,name,' . $site->id,
            'description' => 'nullable|string',
        ]);

        $site->update($request->all());
        return redirect()->route('sites.index')->with('success', 'تم تعديل الموقع بنجاح');
    }

    public function destroy(Site $site)
    {
        $site->delete();
        return redirect()->route('sites.index')->with('success', 'تم حذف الموقع بنجاح');
    }
}