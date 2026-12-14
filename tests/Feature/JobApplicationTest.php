<?php

namespace Tests\Feature;

use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_applications_screen_renders(): void
    {
        $user = User::factory()->create();
        JobApplication::create([
            'user_id' => $user->id,
            'company' => 'شركة',
            'role' => 'مطور',
            'status' => 'applied',
        ]);

        $this->actingAs($user)->get('/applications')->assertOk()->assertSee('شركة');
    }

    public function test_an_application_can_be_recorded(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/applications', [
            'company' => 'نيل سوفت',
            'role' => 'Laravel Developer',
            'status' => 'applied',
            'applied_at' => '2026-01-05',
            'follow_up_at' => '2026-01-12',
        ])->assertRedirect(route('applications.index'));

        $this->assertDatabaseHas('job_applications', ['user_id' => $user->id, 'company' => 'نيل سوفت']);
    }

    public function test_the_follow_up_cannot_precede_the_application(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/applications', [
            'company' => 'شركة',
            'role' => 'مطور',
            'status' => 'applied',
            'applied_at' => '2026-01-10',
            'follow_up_at' => '2026-01-01',
        ])->assertSessionHasErrors('follow_up_at');
    }

    public function test_applications_due_for_follow_up_are_flagged(): void
    {
        $user = User::factory()->create();
        JobApplication::create([
            'user_id' => $user->id,
            'company' => 'محتاجة متابعة',
            'role' => 'مطور',
            'status' => 'applied',
            'follow_up_at' => now()->toDateString(),
        ]);

        $this->actingAs($user)->get('/applications')->assertOk()->assertSee('محتاج متابعة');
    }

    public function test_a_closed_application_is_not_flagged_for_follow_up(): void
    {
        $user = User::factory()->create();
        JobApplication::create([
            'user_id' => $user->id,
            'company' => 'مرفوضة',
            'role' => 'مطور',
            'status' => 'rejected',
            'follow_up_at' => now()->toDateString(),
        ]);

        $this->actingAs($user)->get('/applications')->assertOk()->assertDontSee('محتاج متابعة');
    }

    public function test_an_application_can_be_updated_and_deleted(): void
    {
        $user = User::factory()->create();
        $application = JobApplication::create([
            'user_id' => $user->id,
            'company' => 'شركة',
            'role' => 'مطور',
            'status' => 'applied',
        ]);

        $this->actingAs($user)->put("/applications/{$application->id}", [
            'company' => 'شركة',
            'role' => 'مطور',
            'status' => 'interview',
        ])->assertRedirect(route('applications.index'));

        $this->assertSame('interview', $application->fresh()->status);

        $this->actingAs($user)->delete("/applications/{$application->id}")->assertRedirect(route('applications.index'));
        $this->assertDatabaseMissing('job_applications', ['id' => $application->id]);
    }
}
