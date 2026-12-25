<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    public function index()
    {
        return view('admin.modules', [
            'groups' => Module::orderBy('order')->get()->groupBy('group'),
        ]);
    }

    public function toggle(Request $request, Module $module)
    {
        if ($module->is_core) {
            return back()->with('error', "The \"{$module->name}\" module is core and cannot be disabled.");
        }

        $module->update(['is_enabled' => ! $module->is_enabled]);

        return back()->with('success', "\"{$module->name}\" is now ".($module->is_enabled ? 'enabled' : 'disabled').'.');
    }
}
