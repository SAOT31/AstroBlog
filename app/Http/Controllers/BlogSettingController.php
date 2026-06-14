<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BlogSettingController extends Controller
{
    private function getUploadDisk()
    {
        if (env('AWS_ACCESS_KEY_ID') && env('AWS_SECRET_ACCESS_KEY') && env('AWS_BUCKET')) {
            return 's3';
        }
        return 'public';
    }

    public function edit()
    {
        $blog = Auth::user()->blogs()->first();
        $settings = $blog->settings;
        return view('settings.edit', compact('blog', 'settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'primary_color' => 'required|string|max:20',
            'bg_color' => 'required|string|max:20',
            'text_color' => 'required|string|max:20',
            'accent_color' => 'required|string|max:20',
            'font_family' => 'required|string|in:Inter,Roboto,Outfit',
            'author_bio' => 'nullable|string|max:1000',
            'logo' => 'nullable|image|max:2048',
            'avatar' => 'nullable|image|max:2048',
        ]);

        $blog = Auth::user()->blogs()->first();
        $blog->update([
            'name' => $request->input('name')
        ]);

        $settings = $blog->settings;
        $disk = $this->getUploadDisk();

        $data = [
            'primary_color' => $request->input('primary_color'),
            'bg_color' => $request->input('bg_color'),
            'text_color' => $request->input('text_color'),
            'accent_color' => $request->input('accent_color'),
            'font_family' => $request->input('font_family'),
            'author_bio' => $request->input('author_bio'),
        ];

        if ($request->hasFile('logo')) {
            if ($settings->logo_path) {
                Storage::disk($disk)->delete($settings->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('settings/logos', $disk);
        }

        if ($request->hasFile('avatar')) {
            if ($settings->avatar_path) {
                Storage::disk($disk)->delete($settings->avatar_path);
            }
            $data['avatar_path'] = $request->file('avatar')->store('settings/avatars', $disk);
        }

        $settings->update($data);

        return redirect()->route('settings.edit')->with('success', 'Settings updated successfully.');
    }
}
