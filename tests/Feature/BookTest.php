<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_books_screen_renders(): void
    {
        $user = User::factory()->create();
        Book::create(['user_id' => $user->id, 'title' => 'Clean Code', 'status' => 'reading']);

        $this->actingAs($user)->get('/books')->assertOk()->assertSee('Clean Code');
    }

    public function test_a_book_can_be_added(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/books', [
            'title' => 'العادات الذرية',
            'author' => 'James Clear',
            'status' => 'want',
            'total_pages' => 320,
        ])->assertRedirect(route('books.index'));

        $this->assertDatabaseHas('books', ['user_id' => $user->id, 'title' => 'العادات الذرية']);
    }

    public function test_a_reading_book_gets_a_start_date_automatically(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/books', [
            'title' => 'كتاب',
            'status' => 'reading',
        ]);

        $this->assertNotNull(Book::first()->started_at);
    }

    public function test_a_finished_book_gets_a_finish_date_automatically(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/books', ['title' => 'كتاب', 'status' => 'finished']);

        $this->assertNotNull(Book::first()->finished_at);
    }

    public function test_the_current_page_cannot_pass_the_total_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/books', [
            'title' => 'كتاب',
            'status' => 'reading',
            'total_pages' => 100,
            'current_page' => 150,
        ])->assertSessionHasErrors('current_page');
    }

    public function test_progress_is_calculated_from_the_pages(): void
    {
        $book = new Book(['total_pages' => 200, 'current_page' => 50]);

        $this->assertSame(25, $book->progress());

        $this->assertNull((new Book)->progress());
    }

    public function test_books_can_be_filtered_by_status(): void
    {
        $user = User::factory()->create();
        Book::create(['user_id' => $user->id, 'title' => 'قيد القراءة', 'status' => 'reading']);
        Book::create(['user_id' => $user->id, 'title' => 'مكتمل', 'status' => 'finished']);

        $this->actingAs($user)->get('/books?status=reading')
            ->assertOk()
            ->assertSee('قيد القراءة')
            ->assertDontSee('مكتمل');
    }
}
