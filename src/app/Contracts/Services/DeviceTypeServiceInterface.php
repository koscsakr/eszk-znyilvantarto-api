<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\DeviceType;
use Illuminate\Database\Eloquent\Collection;

interface DeviceTypeServiceInterface
{
    public function getAll(): Collection;
    public function create(array $data): DeviceType;
    public function update(DeviceType $deviceType, array $data): DeviceType;
    public function delete(DeviceType $deviceType): bool;
}
