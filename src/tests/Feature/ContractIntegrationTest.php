<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Contract;
use App\Models\DeviceType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContractIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_contract_and_attach_device_with_serial_number(): void
    {
        $deviceType = DeviceType::create([
            'brand' => 'HP',
            'model' => 'ProBook',
            'type_name' => 'HP Laptop'
        ]);

        $contract = Contract::create([
            'contract_number' => 'CON-TEST-01',
            'title' => 'Bérleti Szerződés',
            'client_name' => 'Próba Kft.',
            'signed_at' => '2026-06-24'
        ]);

        $payload = [
            'device_type_id' => $deviceType->id,
            'serial_number' => 'HP-SERIAL-999'
        ];

        $response = $this->postJson("/api/contracts/{$contract->id}/devices", $payload);
        $response->assertStatus(200);

        $this->assertDatabaseHas('contract_device', [
            'contract_id' => $contract->id,
            'device_type_id' => $deviceType->id,
            'serial_number' => 'HP-SERIAL-999'
        ]);
    }
}
