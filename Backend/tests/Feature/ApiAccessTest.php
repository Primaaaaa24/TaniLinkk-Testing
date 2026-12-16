<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiAccessTest extends TestCase
{
    public function test_home_api_requires_authentication(): void
    {
        $this->getJson('/api/home')->assertUnauthorized();
    }

    public function test_ping_api_returns_a_successful_health_check(): void
    {
        $this->getJson('/api/ping')
            ->assertOk()
            ->assertExactJson(['pong' => true]);
    }
}
