<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingFuzzyController extends Controller
{
    public function index()
    {
        $variables = \App\Models\FuzzyVariable::all();
        $rules = \App\Models\FuzzyRule::all();
        return view('setting_fuzzy.index', compact('variables', 'rules'));
    }

    public function updateVariable(\Illuminate\Http\Request $request, $id)
    {
        $variable = \App\Models\FuzzyVariable::findOrFail($id);
        $validated = $request->validate([
            'batas_bawah' => 'required|integer',
            'batas_atas' => 'required|integer|gt:batas_bawah',
        ]);
        $variable->update($validated);
        return redirect()->back()->with('success', 'Batas Himpunan berhasil diupdate');
    }

    public function updateRule(\Illuminate\Http\Request $request, $id)
    {
        $rule = \App\Models\FuzzyRule::findOrFail($id);
        $validated = $request->validate([
            'pengadaan' => 'required|in:Berkurang,Bertambah',
        ]);
        $rule->update($validated);
        return redirect()->back()->with('success', 'Rule Base berhasil diupdate');
    }
}
