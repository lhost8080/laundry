<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        return view('admin.menus.index', [
            'menus' => Menu::with('items.children')->get(),
        ]);
    }

    public function show(Menu $menu)
    {
        return view('admin.menus.show', [
            'menu' => $menu,
            'items' => $menu->items()->getQuery()->orderBy('order')->get(),
            'allItems' => MenuItem::where('menu_id', $menu->id)->orderBy('order')->get(),
        ]);
    }

    public function storeItem(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'url' => ['required', 'string', 'max:255'],
            'parent_id' => ['nullable', 'exists:menu_items,id'],
            'order' => ['nullable', 'integer'],
        ]);
        $data['menu_id'] = $menu->id;
        $data['order'] = $data['order'] ?? 0;

        MenuItem::create($data);

        return back()->with('success', 'Menu item added.');
    }

    public function updateItem(Request $request, MenuItem $item)
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'url' => ['required', 'string', 'max:255'],
            'parent_id' => ['nullable', 'exists:menu_items,id'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        $item->update($data);

        return back()->with('success', 'Menu item updated.');
    }

    public function destroyItem(MenuItem $item)
    {
        $item->delete();

        return back()->with('success', 'Menu item removed.');
    }
}
