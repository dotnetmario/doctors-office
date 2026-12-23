<?php

namespace App\Http\Controllers\Doctor;

use App\Core\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Organization;
use App\Models\PatientProfile;
use App\Models\PracticePatient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PatientsController extends Controller
{
    public function index(Request $request)
    {
        $doctorId = auth()->id();
        $organizationId = $this->currentOrganizationId();

        // Base patient query
        $baseQuery = PracticePatient::query()
            ->where('organization_id', $organizationId);

        // Statistics
        $statistics = (clone $baseQuery)
            ->selectRaw('
                    COUNT(*) as total,
                    SUM(CASE WHEN status = "active" THEN 1 ELSE 0 END) as active,
                    SUM(CASE WHEN created_at BETWEEN ? AND ? THEN 1 ELSE 0 END) as new
                ',
                [
                    // new patients
                    now()->subDays(10),
                    now()
                ]
            )
            ->first();

        $todayAppointments = Appointment::where('doctor_user_id', $doctorId)
            ->where('organization_id', $organizationId)
            ->whereBetween('starts_at', [
                \Carbon\Carbon::now()->setTime(0, 0),
                \Carbon\Carbon::now()->setTime(23, 59)
            ])
            ->count();


        $allowedSorts = [
            'first_name',
            'email',
            'date_of_birth',
            'status',
            'created_at',
        ];

        $sort = in_array($request->sort, $allowedSorts) ? $request->sort : 'created_at';
        $direction = $request->direction === 'asc' ? 'asc' : 'desc';


        // Patients table
        $patients = (clone $baseQuery)
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $terms = array_filter(explode(' ', $search));

                    foreach ($terms as $term) {
                        $q->where(function ($qq) use ($term) {
                            $qq
                                ->where('first_name', 'LIKE', "%{$term}%")
                                ->orWhere('last_name', 'LIKE', "%{$term}%")
                                ->orWhere('phone', 'LIKE', "%{$term}%")
                                ->orWhere('email', 'LIKE', "%{$term}%")
                                ->orWhere('address', 'LIKE', "%{$term}%")
                                ->orWhere('reference', 'LIKE', "%{$term}%")
                                ->orWhere('insurance', 'LIKE', "%{$term}%")
                                ->orWhere('insurance_number', 'LIKE', "%{$term}%")
                            ;
                        });
                    }
                });
            })
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->when($request->gender, fn($q, $g) => $q->where('gender', $g))
            ->when($request->date_filter, function ($query, $filter) use ($request) {
                $from = $request->date_from;
                $to = $request->date_to;

                if ($filter === 'between' && $from && $to) {
                    $query->whereBetween('last_visit_at', [$from, $to]);
                } elseif ($filter === 'before' && $from) {
                    $query->where('last_visit_at', '<', $from);
                } elseif ($filter === 'after' && $from) {
                    $query->where('last_visit_at', '>', $from);
                }
            })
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
            ->orderBy($sort, $direction)
            ->paginate(15)
            ->withQueryString();


        return view('doctor.patients', compact('patients', 'statistics', 'todayAppointments'));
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
        $organizationId = $this->currentOrganizationId();
        $reference = PracticePatient::createUniqueReference();

        $practicePatient = PracticePatient::create([
            'created_by' => $user->id,
            'organization_id' => $organizationId,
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
        $organizationId = $this->currentOrganizationId();

        $practicePatient = PracticePatient::where('id', $id)
            ->where('organization_id', $organizationId)
            ->first();

        if (empty($practicePatient->id)) {
            return redirect()
                ->back(fallback: route('patients.index'))
                ->with('patient-delete-fail', trans('app.patient-delete-fail'));
        }

        $practicePatient->delete();

        return redirect()
            ->back(fallback: route('patients.index'))
            ->with('patient-delete-success', trans('app.patient-successfully-deleted'));
    }

    public function search(Request $request)
    {
        $organizationId = $this->currentOrganizationId();
        $q = $request['query'] ?? null;

        if ($q === null) {
            return response()->json([]);
        }

        $patients = PracticePatient::where('organization_id', $organizationId)
            ->where('status', 'active')
            ->where(function ($query) use ($q) {
                $query->where('first_name', 'LIKE', "%{$q}%")
                    ->orWhere('last_name', 'LIKE', "%{$q}%")
                    ->orWhere('phone', 'LIKE', "%{$q}%")
                    ->orWhere('reference', 'LIKE', "%{$q}%");
            })
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->select('id', 'first_name', 'last_name', 'reference', 'phone')
            ->get();

        return response()->json($patients);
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
