<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Contract;
use App\Models\DeviceType;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

/**
 * @mixin Contract
 *
 * @property int $id
 * @property string $contract_number
 * @property string $title
 * @property string $client_name
 * @property Carbon|null $signed_at
 * @property Carbon|null $created_at
 * @property Collection<int, DeviceType> $deviceTypes
 */
class ContractDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'contract_number' => $this->contract_number,
            'title' => $this->title,
            'client_name' => $this->client_name,
            'signed_at' => $this->signed_at?->toDateString(),
            'created_at' => $this->created_at?->toIso8601String(),
            'assigned_devices' => $this->deviceTypes->map(function (DeviceType $deviceType) {
                /** @var Pivot|null $pivot */
                $pivot = $deviceType->pivot;

                return [
                    'device_type_id' => $deviceType->id,
                    'brand' => $deviceType->brand,
                    'model' => $deviceType->model,
                    'type_name' => $deviceType->type_name,
                    'serial_number' => $pivot?->getAttribute('serial_number'),
                ];
            }),
        ];
    }
}
