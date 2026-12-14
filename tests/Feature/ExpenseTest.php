<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_expense_screen_renders(): void
    {
        $user = User::factory()->create();
        Expense::create([
            'user_id' => $user->id,
            'title' => 'قهوة',
            'amount' => 45,
            'spent_at' => now()->toDateString(),
        ]);

        $this->actingAs($user)->get('/expenses')->assertOk()->assertSee('قهوة');
    }

    public function test_an_expense_can_be_recorded(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['user_id' => $user->id, 'name' => 'الأكل', 'slug' => 'food']);

        $this->actingAs($user)->post('/expenses', [
            'title' => 'سوبر ماركت',
            'amount' => 320.5,
            'currency' => 'EGP',
            'spent_at' => '2026-01-10',
            'category_id' => $category->id,
        ])->assertRedirect(route('expenses.index'));

        $this->assertDatabaseHas('expenses', [
            'user_id' => $user->id,
            'title' => 'سوبر ماركت',
            'amount' => 320.5,
        ]);
    }

    public function test_amount_must_be_positive(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/expenses', [
            'title' => 'خطأ',
            'amount' => 0,
            'spent_at' => now()->toDateString(),
        ])->assertSessionHasErrors('amount');
    }

    public function test_a_category_from_another_user_is_rejected(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $foreign = Category::create(['user_id' => $other->id, 'name' => 'غيري', 'slug' => 'foreign']);

        $this->actingAs($user)->post('/expenses', [
            'title' => 'محاولة',
            'amount' => 10,
            'spent_at' => now()->toDateString(),
            'category_id' => $foreign->id,
        ])->assertSessionHasErrors('category_id');
    }

    public function test_an_expense_can_be_updated_and_deleted(): void
    {
        $user = User::factory()->create();
        $expense = Expense::create([
            'user_id' => $user->id,
            'title' => 'قديم',
            'amount' => 100,
            'spent_at' => now()->toDateString(),
        ]);

        $this->actingAs($user)->put("/expenses/{$expense->id}", [
            'title' => 'جديد',
            'amount' => 150,
            'spent_at' => now()->toDateString(),
        ])->assertRedirect(route('expenses.index'));

        $this->assertSame('جديد', $expense->fresh()->title);

        $this->actingAs($user)->delete("/expenses/{$expense->id}")
            ->assertRedirect(route('expenses.index'));

        $this->assertDatabaseMissing('expenses', ['id' => $expense->id]);
    }

    public function test_expenses_can_be_filtered_by_category(): void
    {
        $user = User::factory()->create();
        $food = Category::create(['user_id' => $user->id, 'name' => 'أكل', 'slug' => 'food']);
        $car = Category::create(['user_id' => $user->id, 'name' => 'عربية', 'slug' => 'car']);

        Expense::create(['user_id' => $user->id, 'title' => 'غدا', 'amount' => 80, 'spent_at' => now()->toDateString(), 'category_id' => $food->id]);
        Expense::create(['user_id' => $user->id, 'title' => 'بنزين', 'amount' => 400, 'spent_at' => now()->toDateString(), 'category_id' => $car->id]);

        $this->actingAs($user)->get('/expenses?category='.$food->id)
            ->assertOk()
            ->assertSee('غدا')
            ->assertDontSee('بنزين');
    }

    public function test_a_user_cannot_edit_or_delete_another_users_expense(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $expense = Expense::create([
            'user_id' => $other->id,
            'title' => 'ملك غيري',
            'amount' => 50,
            'spent_at' => now()->toDateString(),
        ]);

        $this->actingAs($user)->get("/expenses/{$expense->id}/edit")->assertForbidden();
        $this->actingAs($user)->put("/expenses/{$expense->id}", ['title' => 'x', 'amount' => 1, 'spent_at' => now()->toDateString()])->assertForbidden();
        $this->actingAs($user)->delete("/expenses/{$expense->id}")->assertForbidden();

        $this->assertDatabaseHas('expenses', ['id' => $expense->id, 'title' => 'ملك غيري']);
    }
}
