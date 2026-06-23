<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $groups = [
            'general' => 'Pengaturan Umum',
            'contact' => 'Informasi Kontak',
            'footer' => 'Footer',
        ];

        $settings = [];
        foreach ($groups as $group => $label) {
            $settings[$group] = Setting::where('group', $group)
                ->orderBy('order')
                ->get();
        }

        return view('admin.settings.index', compact('groups'))->with('settingGroups', $settings);
    }

    public function update(Request $request)
    {
        // Validation rules
        $rules = [
            'app_name' => 'nullable|string|max:255',
            'app_description' => 'nullable|string|max:1000',
            'app_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'app_favicon' => 'nullable|image|mimes:ico,png|max:1024',
            'contact_phone' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:255',
            'contact_address' => 'nullable|string|max:500',
            'footer_text' => 'nullable|string|max:500',
            'footer_copyright' => 'nullable|string|max:500',
        ];

        $validated = $request->validate($rules);

        foreach ($validated as $key => $value) {
            $setting = Setting::where('key', $key)->first();

            if (!$setting) {
                continue;
            }

            // Handle file upload
            if ($setting->type === 'file' && $request->hasFile($key)) {
                // Delete old file
                if ($setting->value && Storage::disk('public')->exists($setting->value)) {
                    Storage::disk('public')->delete($setting->value);
                }

                // Upload new file
                $path = $request->file($key)->store('settings', 'public');
                $setting->update(['value' => $path]);
            } elseif ($setting->type !== 'file') {
                $setting->update(['value' => $value]);
            }
        }

        // Clear settings cache
        Cache::forget('app_settings');

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
