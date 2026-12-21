<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /**
     * This function returns the current organization that is selected by the User/Doctor
     * This session variable is set during authentication
     * 
     * @return int
     */
    protected function currentOrganizationId(): int
    {
        return (int) session('active_organization_id');
    }
}
