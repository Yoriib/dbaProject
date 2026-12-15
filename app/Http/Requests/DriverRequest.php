<?php

namespace App\Http\Requests;

use App\Models\Driver;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DriverRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'First_name' => ['required', 'max:20'],
            'Middle_name' => ['nullable', 'max:20'],
            'Last_name' => ['required', 'max:20'],
            'D_status' => ['required', Rule::in(Driver::STATUSES)],
            'Email' => ['nullable', 'email', 'max:255'],
            'Phone_num' => ['required', 'regex:/^[0-9]{7,11}$/'],
        ];

        // The ID is the primary key, so it is only entered when adding a driver.
        if ($this->isMethod('post')) {
            $rules['Driver_id'] = ['required', 'size:3', 'unique:Driver,Driver_id'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'Phone_num.regex' => 'The phone number must be 7 to 11 digits, numbers only.',
        ];
    }

    public function attributes(): array
    {
        return [
            'Driver_id' => 'driver ID',
            'First_name' => 'first name',
            'Middle_name' => 'middle name',
            'Last_name' => 'last name',
            'D_status' => 'status',
            'Phone_num' => 'phone number',
        ];
    }
}
