<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_api_requires_a_token(): void
    {
        $this->getJson('/api/expenses')->assertUnauthorized();
    }

    public function test_a_token_can_be_issued_and_revoked(): void
    {
        $user = User::factory()->create(['password' => Hash::make('password-123')]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password-123',
            'device_name' => 'tests',
        ])->assertCreated();

        $token = $response->json('token');

        $this->assertNotEmpty($token);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('data.email', $user->email);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/logout')
            ->assertNoContent();

        $this->assertSame(0, $user->tokens()->count());
    }

    public function test_wrong_credentials_do_not_get_a_token(): void
    {
        $user = User::factory()->create(['password' => Hash::make('password-123')]);

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'nope',
        ])->assertStatus(422);
    }

    public function test_resources_are_listed_and_created_through_the_api(): void
    {
        $user = User::factory()->create();

        Expense::create([
            'user_id' => $user->id,
            'title' => 'قهوة',
            'amount' => 30,
            'spent_at' => now()->toDateString(),
        ]);

        $token = $user->createToken('tests')->plainTextToken;
        $headers = ['Authorization' => 'Bearer '.$token];

        $this->withHeaders($headers)->getJson('/api/expenses')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'قهوة');

        $this->withHeaders($headers)->postJson('/api/notes', [
            'title' => 'من الموبايل',
            'body' => 'ملاحظة',
        ])->assertCreated()
            ->assertJsonPath('data.title', 'من الموبايل');

        $this->assertDatabaseHas('notes', ['user_id' => $user->id, 'title' => 'من الموبايل']);
    }

    public function test_the_api_rejects_invalid_payloads(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('tests')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/expenses', ['title' => '', 'amount' => -5])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'amount', 'spent_at']);
    }

    public function test_the_api_cannot_reach_another_users_record(): void
    {
        $user = User::factory()->create();
        $note = Note::create(['user_id' => User::factory()->create()->id, 'title' => 'ملك غيري']);

        $token = $user->createToken('tests')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson("/api/notes/{$note->id}")
            ->assertNotFound();
    }

    public function test_budgets_accept_a_year_month_string(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('tests')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/budgets', ['month' => '2026-04', 'amount' => 6000])
            ->assertCreated();

        $this->assertStringStartsWith('2026-04-01', (string) $response->json('data.month'));
        $this->assertDatabaseHas('budgets', ['user_id' => $user->id, 'amount' => 6000]);
    }
}
