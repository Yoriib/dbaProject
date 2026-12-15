<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MaintenanceTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Codes are stored in capitals (OIL, REP, ...), so "oil" is saved as "OIL".
     */
    protected function prepareForValidation(): void
    {
        if ($this->isMethod('post') && is_string($this->input('Maintenance_type_id'))) {
            $this->merge(['Maintenance_type_id' => strtoupper(trim($this->input('Maintenance_type_id')))]);
        }
    }

    public function rules(): array
    {
        $rules = [
            'Name' => [
                'required', 'max:50',
                Rule::unique('Maintenance_types', 'Name')->ignore($this->route('maintenance_type'), 'Maintenance_type_id'),
            ],
        ];

        // The code is the primary key, so it is only entered when adding a type.
        if ($this->isMethod('post')) {
            $rules['Maintenance_type_id'] = ['required', 'regex:/^[A-Z0-9]{3}$/', 'unique:Maintenance_types,Maintenance_type_id'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'Maintenance_type_id.regex' => 'The code must be exactly 3 letters or numbers, such as OIL.',
            'Name.unique' => 'A maintenance type with that name already exists.',
        ];
    }

    public function attributes(): array
    {
        return [
            'Maintenance_type_id' => 'code',
            'Name' => 'name',
        ];
    }
}
