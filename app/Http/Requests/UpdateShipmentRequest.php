<?php

namespace App\Http\Requests;

use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateShipmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        /** @var Shipment $shipment */
        $shipment = $this->route('shipment');

        return $this->user()?->can('update', $shipment) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(function ($query) {
                    $query->where('role', User::ROLE_CUSTOMER);
                }),
            ],
            'carrier_id' => ['required', 'integer', 'exists:carriers,id'],
            'origin_location_id' => ['required', 'integer', 'exists:locations,id'],
            'destination_location_id' => [
                'required',
                'integer',
                'exists:locations,id',
                'different:origin_location_id',
            ],
            'cargo_type' => ['required', 'string', 'max:255'],
            'weight_kg' => ['required', 'numeric', 'gt:0'],
            'volume_cbm' => ['required', 'numeric', 'gt:0'],
            'expected_departure' => ['required', 'date'],
            'expected_arrival' => ['required', 'date', 'after:expected_departure'],
            'estimated_arrival' => ['required', 'date', 'after_or_equal:expected_departure'],
            'current_status' => ['sometimes', 'required', Rule::in(Shipment::STATUSES)],
            'status_description' => ['nullable', 'string', 'max:1000'],
            'admin_override' => ['nullable', 'boolean'],
            'is_delayed' => ['nullable', 'boolean'],
            'delay_hours' => ['nullable', 'numeric', 'min:0'],
            'delay_severity' => ['nullable', 'in:LOW,MEDIUM,HIGH'],
            'delay_reason' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit' => ['required', 'string', 'max:50'],
            'items.*.weight_kg' => ['required', 'numeric', 'gt:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_id.exists' => 'The selected customer must be an active customer account.',
            'destination_location_id.different' => 'The destination location must be different from origin location.',
            'items.min' => 'At least one cargo item must remain attached to the shipment.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'admin_override' => $this->boolean('admin_override'),
            'is_delayed' => $this->boolean('is_delayed'),
        ]);
    }
}
