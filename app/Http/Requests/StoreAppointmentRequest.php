<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // "practice_patient_id" => "46"
        // "doctor_user_id" => "1"
        // "appointment_type" => "consultation"
        // "status" => "confirmed"
        // "date" => "2026-12-18"
        // "starts_at" => "15:00"
        // "ends_at" => "15:31"
        // "notes" => "notes"
        $organizationId = auth()->user()->organizationMembers()->value('organization_id');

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
                        // $fail('Start time must be before end time.');
                        $fail(trans('app.time-start-before-time-end-error'));
                    }

                    if ($end->diffInMinutes($start) < 10) {
                        // $fail('Minimum appointment duration is 10 minutes.');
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
            ->with('create-appointment', true)
            ->with('appointment-create-fail', trans('app.appointment-create-fail'))
            ->withErrors($validator)
            ->withInput();
    }
}
