<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AttachDeviceToContractRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'device_type_id' => ['required', 'integer', 'exists:device_types,id'],
            'serial_number' => ['required', 'string', 'max:100', 'unique:contract_device,serial_number'],
        ];
    }
}
