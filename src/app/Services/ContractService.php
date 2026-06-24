<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\Services\ContractServiceInterface;
use App\Models\Contract;
use Illuminate\Database\Eloquent\Collection;

class ContractService implements ContractServiceInterface
{
    public function getAll(): Collection
    {
        return Contract::all();
    }

    public function create(array $data): Contract
    {
        return Contract::create($data);
    }

    public function update(Contract $contract, array $data): Contract
    {
        $contract->update($data);
        return $contract;
    }

    public function delete(Contract $contract): bool
    {
        return (bool) $contract->delete();
    }
}
