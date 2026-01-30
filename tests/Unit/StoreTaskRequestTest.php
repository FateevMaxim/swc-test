<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

use App\Http\Requests\StoreTaskRequest;

class StoreTaskRequestTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_example(): void
    {
        $this->assertTrue(true);
    }

    public function test_validation_rules()
    {
        $request = new StoreTaskRequest();
        $rules = $request->rules();

        $this->assertArrayHasKey('title', $rules);
        $this->assertStringContainsString('required', $rules['title']);
        $this->assertArrayHasKey('status', $rules);
        $this->assertStringContainsString('in:pending,in_progress,completed', $rules['status']);
    }
}
