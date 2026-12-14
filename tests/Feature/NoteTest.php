<?php

namespace Tests\Feature;

use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_notes_are_listed_with_pinned_first(): void
    {
        $user = User::factory()->create();

        Note::create(['user_id' => $user->id, 'title' => 'عادية', 'body' => 'نص']);
        Note::create(['user_id' => $user->id, 'title' => 'مثبتة', 'body' => 'نص', 'is_pinned' => true]);

        $response = $this->actingAs($user)->get('/notes')->assertOk();

        $response->assertSeeInOrder(['مثبتة', 'عادية']);
    }

    public function test_a_note_can_be_created(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/notes', [
            'title' => 'فكرة',
            'body' => 'اكتبها قبل ما تطير',
            'is_pinned' => '1',
        ])->assertRedirect(route('notes.index'));

        $this->assertDatabaseHas('notes', ['user_id' => $user->id, 'title' => 'فكرة', 'is_pinned' => true]);
    }

    public function test_a_note_can_be_updated_and_deleted(): void
    {
        $user = User::factory()->create();
        $note = Note::create(['user_id' => $user->id, 'title' => 'قديمة']);

        $this->actingAs($user)->put("/notes/{$note->id}", ['title' => 'محدثة'])->assertRedirect(route('notes.index'));
        $this->assertSame('محدثة', $note->fresh()->title);

        $this->actingAs($user)->delete("/notes/{$note->id}")->assertRedirect(route('notes.index'));
        $this->assertDatabaseMissing('notes', ['id' => $note->id]);
    }

    public function test_another_users_note_is_protected(): void
    {
        $user = User::factory()->create();
        $note = Note::create(['user_id' => User::factory()->create()->id, 'title' => 'ملك غيري']);

        $this->actingAs($user)->get("/notes/{$note->id}/edit")->assertForbidden();
        $this->actingAs($user)->delete("/notes/{$note->id}")->assertForbidden();
    }
}
