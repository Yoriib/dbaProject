<?php

namespace App\Http\Requests;

use App\Models\Assignment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Current_fuel_cost is NOT NULL (default 0) but an empty form field arrives as null.
     */
    protected function prepareForValidation(): void
    {
        if ($this->input('Current_fuel_cost') === null) {
            $this->merge(['Current_fuel_cost' => 0]);
        }
    }

    public function rules(): array
    {
        $rules = [
            // No vehicle field: the run uses the driver's one vehicle.
            'Driver_id' => ['required', 'exists:Driver,Driver_id'],
            'Cargo' => ['nullable', 'max:100'],
            'Start_Mileage' => ['nullable', 'integer', 'min:0'],
            'End_Mileage' => [
                'nullable', 'integer', 'min:0', 'required_if:A_Status,Completed',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $start = $this->input('Start_Mileage');
                    if ($value !== null && $start !== null && (int) $value < (int) $start) {
                        $fail('The end mileage can\'t be lower than the start mileage.');
                    }
                },
            ],
            'Current_fuel_cost' => ['required', 'integer', 'min:0'],
            // A new assignment is either queued or started; the other statuses come from editing or finishing it.
            'A_Status' => ['required', Rule::in($this->isMethod('post') ? ['Scheduled', 'Ongoing'] : Assignment::STATUSES)],
        ];

        // The ID is the primary key, so it is only entered when adding an assignment.
        if ($this->isMethod('post')) {
            $rules['Assignment_id'] = ['required', 'size:3', 'unique:Driver_Assignment,Assignment_id'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'End_Mileage.required_if' => 'A completed assignment needs an end mileage.',
        ];
    }

    public function attributes(): array
    {
        return [
            'Assignment_id' => 'assignment ID',
            'Driver_id' => 'driver',
            'Start_Mileage' => 'start mileage',
            'End_Mileage' => 'end mileage',
            'Current_fuel_cost' => 'fuel cost',
            'A_Status' => 'status',
        ];
    }
}
