<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\HouseholdRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HouseholdRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_household_screen_shows_open_requests(): void
    {
        $user = User::factory()->create();
        HouseholdRequest::create(['user_id' => $user->id, 'title' => 'لمبات', 'status' => 'needed']);
        HouseholdRequest::create(['user_id' => $user->id, 'title' => 'خلصان', 'status' => 'done']);

        $this->actingAs($user)->get('/household')
            ->assertOk()
            ->assertSee('لمبات')
            ->assertDontSee('خلصان');
    }

    public function test_a_request_can_be_created_with_a_status(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/household', [
            'title' => 'سلك كهربا',
            'estimated_amount' => 120,
            'status' => 'ordered',
            'assignee' => 'أمينة',
        ])->assertRedirect(route('household.index'));

        $this->assertDatabaseHas('household_requests', [
            'user_id' => $user->id,
            'title' => 'سلك كهربا',
            'status' => 'ordered',
        ]);
    }

    public function test_converting_a_request_records_an_expense_and_closes_it(): void
    {
        $user = User::factory()->create();
        $request = HouseholdRequest::create([
            'user_id' => $user->id,
            'title' => 'مروحة',
            'estimated_amount' => 1450,
            'currency' => 'EGP',
            'status' => 'bought',
        ]);

        $this->actingAs($user)->post("/household/{$request->id}/convert")
            ->assertRedirect(route('household.index'));

        $request->refresh();

        $this->assertSame('done', $request->status);
        $this->assertNotNull($request->completed_at);

        $expense = Expense::first();

        $this->assertNotNull($expense);
        $this->assertSame('1450.00', $expense->amount);
        $this->assertSame($request->id, $expense->household_request_id);
        $this->assertSame('EGP', $expense->currency);
    }

    public function test_a_request_without_an_amount_cannot_be_converted(): void
    {
        $user = User::factory()->create();
        $request = HouseholdRequest::create([
            'user_id' => $user->id,
            'title' => 'من غير مبلغ',
            'status' => 'needed',
        ]);

        $this->actingAs($user)->post("/household/{$request->id}/convert")
            ->assertSessionHasErrors('estimated_amount');

        $this->assertSame(0, Expense::count());
        $this->assertSame('needed', $request->fresh()->status);
    }

    public function test_a_request_cannot_be_converted_twice(): void
    {
        $user = User::factory()->create();
        $request = HouseholdRequest::create([
            'user_id' => $user->id,
            'title' => 'حاجة',
            'estimated_amount' => 300,
            'status' => 'bought',
        ]);

        $this->actingAs($user)->post("/household/{$request->id}/convert");
        $this->actingAs($user)->post("/household/{$request->id}/convert")
            ->assertSessionHasErrors('estimated_amount');

        $this->assertSame(1, Expense::count());
    }

    public function test_the_status_filter_works(): void
    {
        $user = User::factory()->create();
        HouseholdRequest::create(['user_id' => $user->id, 'title' => 'سلك كهربا', 'status' => 'needed']);
        HouseholdRequest::create(['user_id' => $user->id, 'title' => 'لمبات ليد', 'status' => 'bought']);

        $this->actingAs($user)->get('/household?status=bought')
            ->assertOk()
            ->assertSee('لمبات ليد')
            ->assertDontSee('سلك كهربا');
    }

    public function test_another_users_request_cannot_be_converted(): void
    {
        $user = User::factory()->create();
        $request = HouseholdRequest::create([
            'user_id' => User::factory()->create()->id,
            'title' => 'ملك غيري',
            'estimated_amount' => 100,
            'status' => 'needed',
        ]);

        $this->actingAs($user)->post("/household/{$request->id}/convert")->assertForbidden();
        $this->assertSame(0, Expense::count());
    }
}
