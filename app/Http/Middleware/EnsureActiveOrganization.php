<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveOrganization
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user()) {
            return $next($request); // not authenticated, let Fortify handle it
        }

        $activeOrgId = (int) session('active_organization_id');

        // No org set yet — auto-assign the first active one
        if (!$activeOrgId) {
            $activeOrgId = $request->user()->organizationMembers()
                ->where('status', 'active')
                ->value('organization_id');

            // no organization or active one exists for the user
            if (!$activeOrgId) {
                // redirect to an error 
                // redirect to a page where the user can select/create another organization
                return redirect()->route('organizations.index');
            }

            session(['active_organization_id' => (int) $activeOrgId]);
        }

        // Org was set, but user no longer has access (e.g., membership revoked)
        // status is not active / status = (suspended, invited)
        $stillValid = $request->user()->organizationMembers()
            ->where('organization_id', $activeOrgId)
            ->where('status', 'active')
            ->exists();

        if (!$stillValid) {
            session()->forget('active_organization_id');
            return redirect()->route('organizations.index');
        }

        return $next($request);
    }
}
