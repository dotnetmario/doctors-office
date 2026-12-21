<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrganizationsController extends Controller
{
    //

    public function index(Request $request)
    {
        dd('Index of the organizations');
    }

    public function choose(Request $request)
    {
        dd('Choose organization');
    }

    public function switch(Request $request)
    {
        $organizationId = $request->organization_id;

        // Verify the user actually belongs to this org
        $valid = auth()->user()->organizationMembers()
            ->where('organization_id', $organizationId)
            ->where('status', 'active')
            ->exists();

        if (!$valid) {
            return redirect()
                ->back(fallback: route('organizations.index'))
                ->with('organization-switch-fail', trans('app.organization-switch-fail'));
        }

        // set the organization id to the session
        session(['active_organization_id' => $organizationId]);

        return redirect()
            ->back(fallback: route('organizations.index'))
            ->with('organization-switch-success', trans('app.organization-successfully-switched'));
    }
}
