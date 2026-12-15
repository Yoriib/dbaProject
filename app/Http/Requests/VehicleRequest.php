<?php

namespace App\Http\Requests;

use App\Models\Vehicle;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleRequest extends FormRequest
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
        $rules = [
            // One driver, one vehicle: no other vehicle may already use this driver.
            // Left empty, the vehicle is unassigned and free for any driver to take later.
            'Driver_id' => [
                'nullable',
                'exists:Driver,Driver_id',
                Rule::unique('Vehicle', 'Driver_id')->ignore($this->route('vehicle'), 'License_plate'),
            ],
            'vehicle_type' => ['required', 'max:20'],
            'fuel_type' => ['required', 'max:20'],
            'fuel_capacity' => ['required', 'integer', 'min:1'],
            'Cur_mileage' => ['required', 'integer', 'min:0'],
            'V_status' => ['required', Rule::in(Vehicle::STATUSES)],
        ];

        // The plate is the primary key, so it is only entered when adding a vehicle.
        if ($this->isMethod('post')) {
            $rules['License_plate'] = ['required', 'max:7', 'unique:Vehicle,License_plate'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'Driver_id.unique' => 'That driver already has a vehicle. A driver can only have one.',
        ];
    }

    /**
     * Friendly field names for the error messages.
     */
    public function attributes(): array
    {
        return [
            'License_plate' => 'license plate',
            'Driver_id' => 'driver',
            'vehicle_type' => 'vehicle type',
            'fuel_type' => 'fuel type',
            'fuel_capacity' => 'fuel capacity',
            'Cur_mileage' => 'current mileage',
            'V_status' => 'status',
        ];
    }
}
