<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_categories_screen_lists_only_the_owners_categories(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        Category::create(['user_id' => $user->id, 'name' => 'البيت', 'slug' => 'home']);
        Category::create(['user_id' => $other->id, 'name' => 'سري', 'slug' => 'secret']);

        $this->actingAs($user)->get('/categories')
            ->assertOk()
            ->assertSee('البيت')
            ->assertDontSee('سري');
    }

    public function test_a_category_can_be_created_with_a_generated_slug(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/categories', [
            'name' => 'المواصلات',
            'color' => '#1d4ed8',
        ])->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', [
            'user_id' => $user->id,
            'name' => 'المواصلات',
        ]);

        $this->assertNotEmpty(Category::first()->slug);
    }

    public function test_arabic_names_still_get_unique_slugs(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/categories', ['name' => 'البيت']);
        $this->actingAs($user)->post('/categories', ['name' => 'البيت']);

        $slugs = Category::pluck('slug');

        $this->assertCount(2, $slugs);
        $this->assertNotEquals($slugs[0], $slugs[1]);
    }

    public function test_a_category_can_be_updated_and_deleted(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['user_id' => $user->id, 'name' => 'قديم', 'slug' => 'old']);

        $this->actingAs($user)->put("/categories/{$category->id}", ['name' => 'جديد'])
            ->assertRedirect(route('categories.index'));

        $this->assertSame('جديد', $category->fresh()->name);

        $this->actingAs($user)->delete("/categories/{$category->id}")
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_a_user_cannot_touch_another_users_category(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $category = Category::create(['user_id' => $other->id, 'name' => 'ملك غيري', 'slug' => 'theirs']);

        $this->actingAs($user)->get("/categories/{$category->id}/edit")->assertForbidden();
        $this->actingAs($user)->put("/categories/{$category->id}", ['name' => 'مسروق'])->assertForbidden();
        $this->actingAs($user)->delete("/categories/{$category->id}")->assertForbidden();

        $this->assertSame('ملك غيري', $category->fresh()->name);
    }

    public function test_the_name_is_required(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/categories', ['name' => ''])
            ->assertSessionHasErrors('name');
    }
}
