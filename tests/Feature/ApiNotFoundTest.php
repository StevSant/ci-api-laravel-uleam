<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiNotFoundTest extends TestCase
{
    public function test_unknown_api_route_returns_json_404(): void
    {
        $response = $this->get('/api/no-existe');

        $response->assertNotFound()
            ->assertHeader('Content-Type', 'application/json')
            ->assertJsonStructure(['message']);
    }

    public function test_health_endpoint_rejects_post_requests(): void
    {
        $this->postJson('/api/health')->assertStatus(405);
    }
}
