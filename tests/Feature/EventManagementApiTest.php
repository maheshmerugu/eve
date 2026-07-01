<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventManagementApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_login(): void
    {
        $registerResponse = $this->postJson('/api/register', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $registerResponse->assertCreated()
            ->assertJsonPath('status', true)
            ->assertJsonStructure(['data' => ['user', 'token']]);

        $loginResponse = $this->postJson('/api/login', [
            'email' => 'john@example.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonStructure(['data' => ['user', 'token']]);
    }

    public function test_authenticated_user_can_create_and_manage_events(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $createResponse = $this->withToken($token)->postJson('/api/events', [
            'name' => 'Tech Conference',
            'description' => 'Annual tech meetup',
            'event_date' => now()->addWeek()->toDateString(),
            'location' => 'Colombo',
            'max_participants' => 100,
        ]);

        $createResponse->assertCreated()
            ->assertJsonPath('data.name', 'Tech Conference');

        $eventId = $createResponse->json('data.id');

        $this->withToken($token)->getJson("/api/events/{$eventId}")
            ->assertOk()
            ->assertJsonPath('data.id', $eventId);

        $this->withToken($token)->putJson("/api/events/{$eventId}", [
            'name' => 'Updated Conference',
        ])->assertOk()
            ->assertJsonPath('data.name', 'Updated Conference');
    }

    public function test_logout_revokes_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $this->assertEquals(1, $user->tokens()->count());

        $this->withToken($token)->postJson('/api/logout')->assertOk();

        $this->assertEquals(0, $user->fresh()->tokens()->count());
    }
}
