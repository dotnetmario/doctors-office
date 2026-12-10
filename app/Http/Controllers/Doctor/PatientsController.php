<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\PatientProfile;
use App\Models\PracticePatient;
use Illuminate\Http\Request;

class PatientsController extends Controller
{
    public function index(Request $request)
    {

        $doctorId = auth()->id();
        $organizationId = $request->organization_id;

        // Get the doctor's organization
        $organizationId = auth()->user()
            ->organizationMembers()
            ->value('organization_id');

        // Base patient query
        $baseQuery = PracticePatient::query()
            ->where('organization_id', $organizationId)
            // ->join('organizations')
        ;

        // Statistics
        $statistics = [
            'total' => (clone $baseQuery)->count(),

            'active' => (clone $baseQuery)
                ->where('status', 'active')
                ->count(),

            'new' => (clone $baseQuery)
                ->whereBetween('first_visit_at', [
                    now()->subDays(10),
                    now()
                ])
                ->count(),
        ];

        // Patients table
        $patients = (clone $baseQuery)
            ->select([
                'id',
                'organization_id',
                'practice_patients.created_by',
                'first_name',
                'last_name',
                'date_of_birth',
                'phone',
                'email',
                'address',
                'gender',
                'reference_number',
                'status',
                'preferred_contact',
                'insurance',
                'insurance_number',
                'first_visit_at',
                'last_visit_at',
                'created_at',
            ])
            ->with([
                'createdBy:id,first_name,last_name',
                'organization:id,name',
            ])
            ->latest()
            ->paginate(15);


        return view('doctor.patients', compact('patients', 'statistics'));
    }
}
