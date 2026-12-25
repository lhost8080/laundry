<?php

namespace App\Http\Controllers;

use App\Services\LoyaltyService;
use Illuminate\Http\Request;

class LoyaltyController extends Controller
{
    public function redeem(Request $request, LoyaltyService $loyalty)
    {
        abort_unless(module_enabled('loyalty'), 404);

        $data = $request->validate([
            'points' => ['required', 'integer', 'min:1'],
        ]);

        $value = $loyalty->redeem($request->user(), (int) $data['points']);

        return back()->with('status', "Redeemed {$data['points']} points for ".money($value).' wallet credit.');
    }
}
