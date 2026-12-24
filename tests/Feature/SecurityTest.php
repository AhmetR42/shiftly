<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_responses_send_security_headers(): void
    {
        $response = $this->getJson('/api/v1/auth/me');

        $response->assertUnauthorized()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY');

        $csp = $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("script-src 'self'", $csp);
        $this->assertStringContainsString("frame-ancestors 'none'", $csp);
    }

    public function test_the_app_shell_has_no_inline_scripts(): void
    {
        $this->assertStringNotContainsString('<script>', file_get_contents(base_path('frontend/index.html')));
    }

    public function test_tokens_expire(): void
    {
        $this->assertGreaterThan(0, config('sanctum.expiration'));
    }

    public function test_login_is_limited_per_account(): void
    {
        User::factory()->create(['email' => 'sanne@example.com']);

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/v1/auth/login', ['email' => 'sanne@example.com', 'password' => 'nope'])->assertUnprocessable();
        }

        $this->postJson('/api/v1/auth/login', ['email' => 'sanne@example.com', 'password' => 'password'])->assertTooManyRequests();
    }
}
