<?php

declare(strict_types=1);

namespace App\Contracts\Services;

use App\Models\Contract;
use Illuminate\Database\Eloquent\Collection;

interface ContractServiceInterface
{
    public function getAll(): Collection;
    public function create(array $data): Contract;
    public function update(Contract $contract, array $data): Contract;
    public function delete(Contract $contract): bool;
}
