<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAppointmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $organizationId = (int) session('active_organization_id');
        // route model binding
        $appointment = $this->route('appointment');

        return $appointment && $appointment->organization_id === $organizationId;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // $organizationId = auth()->user()->organizationMembers()->value('organization_id');
        $organizationId = (int) session('active_organization_id');

        return [
            'practice_patient_id' => [
                'required',
                'integer',
                Rule::exists('practice_patients', 'id')
                    ->where(function ($query) use ($organizationId) {
                        $query->where('organization_id', $organizationId);
                    })
            ],
            'doctor_user_id' => [
                'required',
                'integer',
                Rule::exists('organization_members', 'user_id')
                    ->where(function ($query) use ($organizationId) {
                        $query->where('organization_id', $organizationId);
                    }),
            ],
            'appointment_type' => ['required', Rule::in(['consultation', 'follow_up', 'checkup', 'emergency', 'other'])],
            'status' => ['required', Rule::in(['pending', 'confirmed', 'cancelled', 'rejected', 'completed', 'no_show'])],
            'notes' => ['nullable', 'string'],

            'date' => ['required', 'date'],
            'ends_at' => ['required', 'date_format:H:i'],
            // 'starts_at' => ['required', 'date_format:H:i'],
            'starts_at' => [
                'required',
                'date_format:H:i',
                function ($attribute, $value, $fail) {
                    $date = $this->input('date');
                    $endsAt = $this->input('ends_at');

                    $start = \Carbon\Carbon::parse("$date $value");
                    $end = \Carbon\Carbon::parse("$date $endsAt");

                    if ($start->gte($end)) {
                        $fail(trans('app.time-start-before-time-end-error'));
                    }

                    if ($start->diffInMinutes($end) < 10) {
                        $fail(trans('app.minimum-appointment-duration-minutes', ['mins' => 10]));
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'practice_patient_id.exists' => 'The selected patient does not exist or does not belong to your organization.',
            'doctor_user_id.exists' => 'The selected doctor does not belong to your organization or is not active.',
        ];
    }

    public function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        return redirect()
            ->back(fallback: route('appointments.index'))
            // return the id of the appointment for edit route
            ->with('edit-appointment', $this->route('appointment')?->id)
            ->with('appointment-update-fail', trans('app.appointment-update-fail'))
            ->withErrors($validator)
            ->withInput();
    }
}
