<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class LegalController extends Controller
{
    /**
     * Show the legal policies editor.
     */
    public function edit()
    {
        return view('admin.settings.policies', [
            'terms' => Setting::get('policy_terms'),
            'privacy' => Setting::get('policy_privacy'),
            'refund' => Setting::get('policy_refund'),
            'partners' => Setting::get('policy_partners'),
        ]);
    }

    /**
     * Update the legal policies.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'terms' => 'nullable|string',
            'privacy' => 'nullable|string',
            'refund' => 'nullable|string',
            'partners' => 'nullable|string',
        ]);

        Setting::set('policy_terms', $validated['terms'], 'legal');
        Setting::set('policy_privacy', $validated['privacy'], 'legal');
        Setting::set('policy_refund', $validated['refund'], 'legal');
        Setting::set('policy_partners', $validated['partners'], 'legal');

        return response()->json(['success' => true, 'message' => 'Políticas actualizadas correctamente.']);
    }
}
