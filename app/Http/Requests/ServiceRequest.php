<?php

namespace App\Http\Requests;

use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Service_total_cost is NOT NULL (default 0) but an empty form field arrives as null.
     */
    protected function prepareForValidation(): void
    {
        if ($this->input('Service_total_cost') === null) {
            $this->merge(['Service_total_cost' => 0]);
        }
    }

    public function rules(): array
    {
        $rules = [
            'License_plate' => ['required', 'exists:Vehicle,License_plate'],
            'Maintenance_type_id' => ['required', 'exists:Maintenance_types,Maintenance_type_id'],
            'Service_date_start' => ['required', 'date'],
            'Service_date_end' => ['nullable', 'date', 'after_or_equal:Service_date_start', 'required_if:S_status,Completed'],
            'Service_total_cost' => ['required', 'integer', 'min:0'],
            // A new service is either queued or started; the other statuses come from editing or finishing it.
            'S_status' => ['required', Rule::in($this->isMethod('post') ? ['Scheduled', 'Ongoing'] : Service::STATUSES)],
        ];

        // The ID is the primary key, so it is only entered when adding a service.
        if ($this->isMethod('post')) {
            $rules['Service_id'] = ['required', 'size:3', 'unique:Service,Service_id'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'Service_date_end.required_if' => 'A completed service needs an end date.',
            'Service_date_end.after_or_equal' => 'The end date can\'t be before the start date.',
        ];
    }

    public function attributes(): array
    {
        return [
            'Service_id' => 'service ID',
            'License_plate' => 'vehicle',
            'Maintenance_type_id' => 'maintenance type',
            'Service_date_start' => 'start date',
            'Service_date_end' => 'end date',
            'Service_total_cost' => 'cost',
            'S_status' => 'status',
        ];
    }
}
