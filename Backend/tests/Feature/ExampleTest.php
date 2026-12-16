<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_ping_api_returns_a_successful_health_check(): void
    {
        $this->getJson('/api/ping')
            ->assertOk()
            ->assertExactJson(['pong' => true]);
    }
}
