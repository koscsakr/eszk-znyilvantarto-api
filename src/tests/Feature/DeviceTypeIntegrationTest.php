<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\DeviceType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeviceTypeIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_all_device_types(): void
    {
        DeviceType::create([
            'brand' => 'Dell',
            'model' => 'Latitude 5540',
            'type_name' => 'Dell Teszt Laptop'
        ]);

        $response = $this->getJson('/api/devices');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment([
                'brand' => 'Dell',
                'model' => 'Latitude 5540'
            ]);
    }

    public function test_validation_prevents_creating_invalid_device_type(): void
    {
        $response = $this->postJson('/api/devices', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['brand', 'model', 'type_name']);
    }
}
