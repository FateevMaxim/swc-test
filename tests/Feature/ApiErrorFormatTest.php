<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ApiErrorFormatTest extends TestCase
{
    public function test_api_returns_json_on_error_without_accept_header(): void
    {
        // Пытаемся зайти на несуществующий API маршрут без заголовка Accept: application/json
        $response = $this->get('/api/non-existent-route');

        // Ожидаем JSON, но без настроек скорее всего получим HTML
        $response->assertHeader('Content-Type', 'application/json');
        $response->assertStatus(404);
    }

    public function test_unauthenticated_api_request_returns_json_without_accept_header(): void
    {
        // Пытаемся зайти на защищенный API маршрут без токена и без заголовка Accept
        $response = $this->get('/api/tasks');

        $response->assertHeader('Content-Type', 'application/json');
        $response->assertStatus(401);
    }
}
