<?php

namespace App\Http\Controllers\Admin;

use App\Models\Branch;
use App\Models\InventoryItem;
use App\Models\Supplier;
use Illuminate\Http\Request;

class InventoryItemController extends ResourceController
{
    protected function model(): string { return InventoryItem::class; }
    protected function labels(): array { return ['Inventory Item', 'Inventory']; }
    protected function key(): string { return 'inventory'; }

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Item'],
            ['key' => 'sku', 'label' => 'SKU'],
            ['key' => 'quantity', 'label' => 'Qty'],
            ['key' => 'reorder_level', 'label' => 'Reorder At'],
            ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'required' => true, 'col' => 6],
            ['name' => 'sku', 'label' => 'SKU', 'col' => 3],
            ['name' => 'category', 'label' => 'Category', 'col' => 3],
            ['name' => 'unit', 'label' => 'Unit', 'col' => 3, 'default' => 'unit'],
            ['name' => 'quantity', 'label' => 'Quantity', 'type' => 'number', 'col' => 3, 'default' => 0],
            ['name' => 'reorder_level', 'label' => 'Reorder Level', 'type' => 'number', 'col' => 3, 'default' => 0],
            ['name' => 'cost', 'label' => 'Unit Cost', 'type' => 'number', 'col' => 3, 'default' => 0],
            ['name' => 'supplier_id', 'label' => 'Supplier', 'type' => 'select', 'col' => 6,
                'options' => ['' => '— None —'] + Supplier::pluck('name', 'id')->all()],
            ['name' => 'branch_id', 'label' => 'Branch', 'type' => 'select', 'col' => 6,
                'options' => ['' => '— Any —'] + Branch::pluck('name', 'id')->all()],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'col' => 6, 'default' => true],
        ];
    }

    /** Record a stock movement (in/out) and adjust the quantity. */
    public function adjust(Request $request, $id)
    {
        $data = $request->validate([
            'type' => ['required', 'in:in,out'],
            'quantity' => ['required', 'numeric', 'min:0.01'],
            'reason' => ['nullable', 'string', 'max:190'],
        ]);

        $item = InventoryItem::findOrFail($id);
        $delta = $data['type'] === 'in' ? $data['quantity'] : -$data['quantity'];
        $item->increment('quantity', $delta);
        $item->movements()->create([
            'user_id' => auth()->id(),
            'type' => $data['type'],
            'quantity' => $data['quantity'],
            'reason' => $data['reason'] ?? null,
        ]);

        return back()->with('success', 'Stock updated.');
    }
}
