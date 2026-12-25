<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;

class TeamController extends Controller
{
    public function index()
    {
        return view('pages.team', [
            'team' => TeamMember::active()->ordered()->get(),
        ]);
    }

    public function show(TeamMember $teamMember)
    {
        abort_unless($teamMember->is_active, 404);

        return view('pages.team-details', [
            'member' => $teamMember,
            'others' => TeamMember::active()->where('id', '!=', $teamMember->id)->ordered()->limit(4)->get(),
        ]);
    }
}
