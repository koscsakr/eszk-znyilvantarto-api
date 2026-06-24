<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContractRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

	public function rules(): array
	{
		return [
			'contract_number' => [
				'required',
				'string',
				'max:50',
				'unique:contracts,contract_number,' . ($this->route('contract')?->id ?? 'NULL')
			],
			'title' => ['required', 'string', 'max:255'],
			'client_name' => ['required', 'string', 'max:255'],
			'signed_at' => ['required', 'date', 'date_format:Y-m-d'],
		];
	}
}
