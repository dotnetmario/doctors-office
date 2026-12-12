<?php

namespace App\Http\Controllers\Doctor;

use App\Core\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\PatientProfile;
use App\Models\PracticePatient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
                'reference',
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

    public function create(Request $request)
    {
        try {
            $request->validate([
                'first_name' => ['required', 'string', 'max:255'],
                'last_name' => ['required', 'string', 'max:255'],
                'gender' => ['required', 'string', Rule::in(['male', 'female'])],
                'date_of_birth' => ['nullable', 'date', 'before:today', 'after:1900-01-01'],
                'status' => ['required', 'string', Rule::in(['active', 'archived'])],
                'phone' => ['nullable', 'string', 'regex:/^(?:\+212|0)( )?[67](?: ?\d){8}$/'],
                'email' => ['nullable', 'string', 'email', 'max:255'],
                'preferred_contact' => ['nullable', 'string', Rule::in(['phone', 'email', 'sms', 'whatsapp'])],
                'address' => ['nullable', 'string'],
                'insurance' => ['nullable', 'string', 'max:255'],
                'insurance_number' => ['nullable', 'string', 'max:255'],
            ], [
                'phone.regex' => trans('auth.phone_format'),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()
                ->back(fallback: route('patients.index'))
                ->with('create-patient', true)
                ->with('patient-create-fail', trans('app.patient-create-fail'))
                ->withErrors($e->errors())
                ->withInput();
        }

        $phone = Helper::normalizePhoneNumber($request['phone']);
        $user = auth()->user();
        $organization = $user->organizationMembers()->first();
        $reference = PracticePatient::createUniqueReference();

        $practicePatient = PracticePatient::create([
            'created_by' => $user->id,
            'organization_id' => $organization->id,
            'reference' => $reference,
            'first_name' => $request['first_name'],
            'last_name' => $request['last_name'],
            'gender' => $request['gender'],
            'date_of_birth' => $request['date_of_birth'],
            'status' => $request['status'],
            'phone' => $phone,
            'email' => $request['email'],
            'preferred_contact' => $request['preferred_contact'],
            'address' => $request['address'],
            'insurance' => $request['insurance'],
            'insurance_number' => $request['insurance_number'],
        ]);

        return redirect()
            ->back(fallback: route('patients.index'))
            ->with('patient-update-success', trans('app.patient-successfully-created'));
    }

    public function update(Request $request, int $id)
    {
        try {
            $practicePatient = PracticePatient::find($id);

            $request->validate([
                'first_name' => ['required', 'string', 'max:255'],
                'last_name' => ['required', 'string', 'max:255'],
                'gender' => ['required', 'string', Rule::in(['male', 'female'])],
                'date_of_birth' => ['nullable', 'date', 'before:today', 'after:1900-01-01'],
                'status' => ['required', 'string', Rule::in(['active', 'archived'])],
                'phone' => ['nullable', 'string', 'regex:/^(?:\+212|0)( )?[67](?: ?\d){8}$/'],
                'email' => ['nullable', 'string', 'email', 'max:255'],
                'preferred_contact' => ['nullable', 'string', Rule::in(['phone', 'email', 'sms', 'whatsapp'])],
                'address' => ['nullable', 'string'],
                'insurance' => ['nullable', 'string', 'max:255'],
                'insurance_number' => ['nullable', 'string', 'max:255'],
            ], [
                'phone.regex' => trans('auth.phone_format'),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()
                ->back(fallback: route('patients.index'))
                ->with('edit-patient', $id)
                ->with('edit-patient-avatarhtml', $practicePatient->avatarHtmlCode(true))
                ->with('edit-patient-statushtml', $practicePatient->statusHtml)
                ->with('edit-patient-reference', $practicePatient->reference)
                ->with('edit-patient-name', $practicePatient->name)
                ->with('patient-update-fail', trans('app.patient-update-fail'))
                ->withErrors($e->errors())
                ->withInput();
        }

        // normalize the phone number
        $phone = Helper::normalizePhoneNumber($request['phone']);

        if ($practicePatient) {
            $practicePatient->first_name = $request['first_name'];
            $practicePatient->last_name = $request['last_name'];
            $practicePatient->gender = $request['gender'];
            $practicePatient->date_of_birth = $request['date_of_birth'];
            $practicePatient->status = $request['status'];
            $practicePatient->phone = $phone;
            $practicePatient->email = $request['email'];
            $practicePatient->preferred_contact = $request['preferred_contact'];
            $practicePatient->address = $request['address'];
            $practicePatient->insurance = $request['insurance'];
            $practicePatient->insurance_number = $request['insurance_number'];

            $practicePatient->update();
        }

        return redirect()
            ->back(fallback: route('patients.index'))
            ->with('patient-update-success', trans('app.patient-successfully-updated'));
    }

    public function destroy(Request $request, int $id)
    {
        $practicePatient = PracticePatient::find($id);

        $practicePatient->delete();

        return redirect()
            ->back(fallback: route('patients.index'))
            ->with('patient-delete-success', trans('app.patient-successfully-deleted'));
    }
    // public function archive(Request $request, int $id)
    // {
    //     $practicePatient = PracticePatient::find($id);

    //     $practicePatient->update([
    //         'status' => 'archived'
    //     ]);

    //     return redirect()
    //         ->back(fallback: route('patients.index'))
    //         ->with('patient-update-success', trans('app.patient-successfully-updated'));
    // }
    // public function restore(Request $request, int $id)
    // {
    //     $practicePatient = PracticePatient::find($id);

    //     $practicePatient->update([
    //         'status' => 'active'
    //     ]);

    //     return redirect()
    //         ->back(fallback: route('patients.index'))
    //         ->with('patient-update-success', trans('app.patient-successfully-updated'));
    // }
}
