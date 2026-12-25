<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $groups = Setting::orderBy('group')->orderBy('id')->get()->groupBy('group');

        return view('admin.settings', ['groups' => $groups]);
    }

    public function update(Request $request)
    {
        $values = $request->input('settings', []);

        foreach ($values as $key => $value) {
            $setting = Setting::where('key', $key)->first();
            if (! $setting) {
                continue;
            }

            // Image settings can be uploaded via a file input named files[key].
            if ($setting->type === 'image' && $request->hasFile("files.$key")) {
                $value = $request->file("files.$key")->store('settings', 'public');
            }

            $setting->update(['value' => $value]);
        }

        // Handle any file uploads for image settings that had no text value.
        foreach ((array) $request->file('files', []) as $key => $file) {
            $setting = Setting::where('key', $key)->first();
            if ($setting && $file) {
                $setting->update(['value' => $file->store('settings', 'public')]);
            }
        }

        Setting::flush();

        return back()->with('success', 'Settings saved successfully.');
    }
}
