<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\DeviceType;
use Illuminate\Support\Carbon;

/**
 * @mixin DeviceType
 *
 * @property int $id
 * @property string $brand
 * @property string $model
 * @property string $type_name
 * @property Carbon|null $created_at
 */

class DeviceTypeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'brand' => $this->brand,
            'model' => $this->model,
            'type_name' => $this->type_name,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
