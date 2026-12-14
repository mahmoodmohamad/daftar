<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\VideoIdea;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VideoIdeaTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_ideas_screen_renders(): void
    {
        $user = User::factory()->create();
        VideoIdea::create(['user_id' => $user->id, 'channel' => 'ألف ومضة', 'title' => 'فكرة', 'status' => 'idea']);

        $this->actingAs($user)->get('/ideas')->assertOk()->assertSee('ألف ومضة');
    }

    public function test_an_idea_can_be_created(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/ideas', [
            'channel' => 'خطوة وذكرى',
            'title' => 'فيديو جديد',
            'hook' => 'ابدأ بحاجة واحدة',
            'status' => 'script',
        ])->assertRedirect(route('ideas.index'));

        $this->assertDatabaseHas('video_ideas', ['user_id' => $user->id, 'title' => 'فيديو جديد', 'status' => 'script']);
    }

    public function test_the_status_must_be_known(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/ideas', [
            'channel' => 'قناة',
            'title' => 'فيديو',
            'status' => 'منشور جدا',
        ])->assertSessionHasErrors('status');
    }

    public function test_the_published_link_must_be_a_url(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/ideas', [
            'channel' => 'قناة',
            'title' => 'فيديو',
            'status' => 'published',
            'published_url' => 'مش لينك',
        ])->assertSessionHasErrors('published_url');
    }

    public function test_ideas_can_be_filtered_by_channel(): void
    {
        $user = User::factory()->create();
        VideoIdea::create(['user_id' => $user->id, 'channel' => 'قناة أ', 'title' => 'فكرة أ', 'status' => 'idea']);
        VideoIdea::create(['user_id' => $user->id, 'channel' => 'قناة ب', 'title' => 'فكرة ب', 'status' => 'idea']);

        $this->actingAs($user)->get('/ideas?channel=قناة أ')
            ->assertOk()
            ->assertSee('فكرة أ')
            ->assertDontSee('فكرة ب');
    }

    public function test_an_idea_can_be_updated_and_deleted(): void
    {
        $user = User::factory()->create();
        $idea = VideoIdea::create(['user_id' => $user->id, 'channel' => 'قناة', 'title' => 'قديمة', 'status' => 'idea']);

        $this->actingAs($user)->put("/ideas/{$idea->id}", [
            'channel' => 'قناة',
            'title' => 'جديدة',
            'status' => 'filming',
        ])->assertRedirect(route('ideas.index'));

        $this->assertSame('filming', $idea->fresh()->status);

        $this->actingAs($user)->delete("/ideas/{$idea->id}")->assertRedirect(route('ideas.index'));
        $this->assertDatabaseMissing('video_ideas', ['id' => $idea->id]);
    }
}
