<?php

namespace App\Http\Controllers;

use App\Models\PortalCompanyBylaw;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PortalBylawController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $this->authorizePage($user);

        $bylaw = PortalCompanyBylaw::orderByDesc('id')->first();

        return view('portal-bylaws.edit', compact('bylaw'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $this->authorizePage($user);

        $validated = $request->validate([
            'title' => 'required|string|max:180',
            'body' => 'required|string',
        ]);

        $bylaw = PortalCompanyBylaw::orderByDesc('id')->first();
        if ($bylaw) {
            $bylaw->update([
                'title' => $validated['title'],
                'body' => $validated['body'],
                'updated_by' => $user->id,
            ]);
        } else {
            PortalCompanyBylaw::create([
                'title' => $validated['title'],
                'body' => $validated['body'],
                'updated_by' => $user->id,
            ]);
        }

        return redirect()->route('portal-bylaws.edit')->with('success', 'تم حفظ اللائحة وستظهر مباشرة في البوابة.');
    }

    private function authorizePage($user): void
    {
        if (!$user || !$user->can('مدير الشؤون الادارية')) {
            abort(403, 'غير مصرح لك بتعديل لائحة الشركة.');
        }
    }
}
