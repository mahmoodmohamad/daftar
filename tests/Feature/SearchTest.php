<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Expense;
use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_finds_matches_across_modules(): void
    {
        $user = User::factory()->create();

        Expense::create(['user_id' => $user->id, 'title' => 'فاتورة الكهربا', 'amount' => 300, 'spent_at' => now()->toDateString()]);
        Note::create(['user_id' => $user->id, 'title' => 'ملاحظة كهربا', 'body' => 'راجع العداد']);
        Book::create(['user_id' => $user->id, 'title' => 'كتاب', 'author' => 'مؤلف', 'status' => 'want']);

        $this->actingAs($user)->get('/search?q=كهربا')
            ->assertOk()
            ->assertSee('فاتورة الكهربا')
            ->assertSee('ملاحظة كهربا')
            ->assertDontSee('كتاب');
    }

    public function test_search_never_returns_another_users_data(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        Note::create(['user_id' => $other->id, 'title' => 'سري جدا', 'body' => 'كهربا']);

        $this->actingAs($user)->get('/search?q=كهربا')
            ->assertOk()
            ->assertDontSee('سري جدا');
    }

    public function test_a_very_short_term_returns_no_sections(): void
    {
        $user = User::factory()->create();
        Note::create(['user_id' => $user->id, 'title' => 'أ', 'body' => 'أ']);

        $this->actingAs($user)->get('/search?q=أ')
            ->assertOk()
            ->assertSee('اكتب حاجة في خانة البحث فوق');
    }
}
