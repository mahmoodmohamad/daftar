<?php

namespace Tests\Feature;

use App\Models\Reminder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReminderTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_reminders_screen_renders(): void
    {
        $user = User::factory()->create();
        Reminder::create([
            'user_id' => $user->id,
            'title' => 'ادفع الفاتورة',
            'remind_at' => now()->addDay(),
        ]);

        $this->actingAs($user)->get('/reminders')->assertOk()->assertSee('ادفع الفاتورة');
    }

    public function test_a_reminder_can_be_created(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/reminders', [
            'title' => 'مكالمة',
            'remind_at' => '2026-03-01T10:30',
            'priority' => 'high',
        ])->assertRedirect(route('reminders.index'));

        $this->assertDatabaseHas('reminders', ['user_id' => $user->id, 'title' => 'مكالمة', 'priority' => 'high']);
    }

    public function test_an_invalid_priority_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/reminders', [
            'title' => 'مكالمة',
            'remind_at' => '2026-03-01T10:30',
            'priority' => 'urgent',
        ])->assertSessionHasErrors('priority');
    }

    public function test_a_reminder_can_be_marked_done_and_reopened(): void
    {
        $user = User::factory()->create();
        $reminder = Reminder::create([
            'user_id' => $user->id,
            'title' => 'حاجة',
            'remind_at' => now()->addDay(),
        ]);

        $this->actingAs($user)->post("/reminders/{$reminder->id}/toggle")->assertRedirect();

        $this->assertTrue($reminder->fresh()->is_done);
        $this->assertNotNull($reminder->fresh()->completed_at);

        $this->actingAs($user)->post("/reminders/{$reminder->id}/toggle");

        $this->assertFalse($reminder->fresh()->is_done);
        $this->assertNull($reminder->fresh()->completed_at);
    }

    public function test_another_users_reminder_cannot_be_toggled(): void
    {
        $user = User::factory()->create();
        $reminder = Reminder::create([
            'user_id' => User::factory()->create()->id,
            'title' => 'ملك غيري',
            'remind_at' => now()->addDay(),
        ]);

        $this->actingAs($user)->post("/reminders/{$reminder->id}/toggle")->assertForbidden();
        $this->assertFalse($reminder->fresh()->is_done);
    }
}
