<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AddressController extends Controller
{
    public function index()
    {
        return view('customer.addresses', [
            'addresses' => auth()->user()->addresses()->latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $this->applyDefault($data);
        auth()->user()->addresses()->create($data);

        return back()->with('status', 'Address added.');
    }

    public function update(Request $request, Address $address)
    {
        $this->authorizeAddress($address);
        $data = $this->validated($request);
        $this->applyDefault($data);
        $address->update($data);

        return back()->with('status', 'Address updated.');
    }

    public function destroy(Address $address)
    {
        $this->authorizeAddress($address);
        $address->delete();

        return back()->with('status', 'Address removed.');
    }

    public function setDefault(Address $address)
    {
        $this->authorizeAddress($address);
        auth()->user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return back()->with('status', 'Default address set.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'label' => ['nullable', 'string', 'max:60'],
            'contact_name' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'lga' => ['nullable', 'string', 'max:120'],
            'type' => ['required', Rule::in(['pickup', 'delivery', 'both'])],
            'is_default' => ['nullable', 'boolean'],
        ]);
    }

    /** If flagged default, clear the flag on the user's other addresses. */
    private function applyDefault(array &$data): void
    {
        $data['is_default'] = ! empty($data['is_default']);
        if ($data['is_default']) {
            auth()->user()->addresses()->update(['is_default' => false]);
        }
    }

    private function authorizeAddress(Address $address): void
    {
        abort_unless($address->user_id === auth()->id(), 403);
    }
}
