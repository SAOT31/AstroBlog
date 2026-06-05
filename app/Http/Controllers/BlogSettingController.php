<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BlogSettingController extends Controller
{
    public function edit()
    {
        $settings = Auth::user()->blogs()->first()->settings;
        return view('settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'primary_color' => 'required|string|max:20',
            'font_family' => 'required|string|max:50',
            'author_bio' => 'nullable|string|max:1000',
        ]);

        $settings = Auth::user()->blogs()->first()->settings;
        $settings->update([
            'primary_color' => $request->input('primary_color'),
            'font_family' => $request->input('font_family'),
            'author_bio' => $request->input('author_bio'),
        ]);

        return redirect()->route('settings.edit')->with('success', 'Configuración actualizada exitosamente.');
    }
}
