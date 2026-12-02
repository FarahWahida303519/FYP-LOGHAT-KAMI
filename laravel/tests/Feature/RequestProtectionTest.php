<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RequestProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_cross_site_write_requires_csrf_token(): void
    {
        // Exercise real middleware; Laravel normally skips request-forgery checks during tests.
        $this->app['env'] = 'local';
        $this->postJson('/api/register', ['full_name' => 'Attacker', 'email' => 'attack@example.com', 'password' => 'Securepassword123', 'password_confirmation' => 'Securepassword123'], ['Sec-Fetch-Site' => 'cross-site'])->assertStatus(419);
    }
}
