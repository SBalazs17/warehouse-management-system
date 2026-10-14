<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'admin'): User
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
            'role' => $role,
        ]);

        return $user->fresh();
    }

    public function test_user_can_login_with_correct_credentials(): void
    {
        $this->createUser();

        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $response->assertOk();
        $response->assertJsonStructure(['token', 'user' => ['id', 'name', 'email', 'role']]);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $this->createUser();

        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('email');
    }

    public function test_successful_login_is_written_to_the_activity_log(): void
    {
        $user = $this->createUser();

        $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'action' => 'login',
        ]);
    }

    public function test_failed_login_is_written_to_the_activity_log(): void
    {
        $this->createUser();

        $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'wrong-password',
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'login_failed',
        ]);
    }

    public function test_unknown_email_is_logged_without_a_user(): void
    {
        $this->postJson('/api/login', [
            'email' => 'nobody@example.com',
            'password' => 'password123',
        ]);

        $log = ActivityLog::where('action', 'login_failed')->first();

        $this->assertNotNull($log);
        $this->assertNull($log->user_id);
    }

    public function test_account_is_blocked_after_five_failed_attempts(): void
    {
        $this->createUser();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/api/login', [
                'email' => 'test@example.com',
                'password' => 'wrong-password',
            ]);
        }

        $response = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(429);
        $response->assertJsonStructure(['message', 'retry_after']);

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'login_blocked',
        ]);
    }

    public function test_successful_login_clears_the_attempt_counter(): void
    {
        $this->createUser();

        for ($attempt = 0; $attempt < 3; $attempt++) {
            $this->postJson('/api/login', [
                'email' => 'test@example.com',
                'password' => 'wrong-password',
            ]);
        }

        $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ])->assertOk();

        for ($attempt = 0; $attempt < 4; $attempt++) {
            $this->postJson('/api/login', [
                'email' => 'test@example.com',
                'password' => 'wrong-password',
            ])->assertStatus(422);
        }
    }

    public function test_me_returns_the_logged_in_user(): void
    {
        $user = $this->createUser('warehouse_manager');

        $response = $this->actingAs($user)->getJson('/api/me');

        $response->assertOk();
        $response->assertJsonPath('data.email', 'test@example.com');
        $response->assertJsonPath('data.role', 'warehouse_manager');
    }

    public function test_me_is_not_available_without_a_token(): void
    {
        $this->getJson('/api/me')->assertStatus(401);
    }

    public function test_logout_deletes_the_token(): void
    {
        $user = $this->createUser();

        $token = $user->createToken('api-token')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/logout')
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);

        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'action' => 'logout',
        ]);
    }
}