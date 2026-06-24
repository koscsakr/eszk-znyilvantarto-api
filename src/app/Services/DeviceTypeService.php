<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Services\DeviceTypeServiceInterface;
use App\Models\DeviceType;
use Illuminate\Database\Eloquent\Collection;

class DeviceTypeService implements DeviceTypeServiceInterface
{
    public function getAll(): Collection
    {
        return DeviceType::all();
    }

    public function create(array $data): DeviceType
    {
        return DeviceType::create($data);
    }

    public function update(DeviceType $deviceType, array $data): DeviceType
    {
        $deviceType->update($data);
        return $deviceType;
    }

    public function delete(DeviceType $deviceType): bool
    {
        return (bool) $deviceType->delete();
    }
}
