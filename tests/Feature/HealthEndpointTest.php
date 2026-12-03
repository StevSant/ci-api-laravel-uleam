<?php

namespace Tests\Feature;

use Tests\TestCase;

class HealthEndpointTest extends TestCase
{
    public function test_health_endpoint_reports_ok_status(): void
    {
        $response = $this->getJson('/api/health');

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/json')
            ->assertJsonPath('status', 'ok')
            ->assertJsonStructure(['status', 'service', 'timestamp']);
    }

    public function test_health_endpoint_returns_the_configured_service_name(): void
    {
        config(['app.name' => 'ci-api-laravel']);

        $this->getJson('/api/health')
            ->assertOk()
            ->assertJsonPath('service', 'ci-api-laravel');
    }
}
