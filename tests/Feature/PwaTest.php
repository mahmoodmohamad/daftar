<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PwaTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_manifest_is_valid_and_rtl(): void
    {
        $path = public_path('manifest.webmanifest');

        $this->assertFileExists($path);

        $manifest = json_decode((string) file_get_contents($path), true);

        $this->assertIsArray($manifest);
        $this->assertSame('rtl', $manifest['dir']);
        $this->assertSame('ar', $manifest['lang']);
        $this->assertSame('standalone', $manifest['display']);

        foreach (['192x192', '512x512'] as $size) {
            $this->assertContains($size, array_column($manifest['icons'], 'sizes'));
        }

        foreach ($manifest['icons'] as $icon) {
            $this->assertFileExists(public_path($icon['src']));
        }
    }

    public function test_the_service_worker_is_published(): void
    {
        $this->assertFileExists(public_path('sw.js'));

        $worker = (string) file_get_contents(public_path('sw.js'));

        $this->assertStringContainsString('/offline', $worker);
        $this->assertStringContainsString('addEventListener', $worker);
    }

    public function test_the_offline_page_is_reachable(): void
    {
        $this->get('/offline')->assertOk()->assertSee('مفيش اتصال');
    }

    public function test_the_app_shell_declares_the_manifest_and_theme(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')
            ->assertOk()
            ->assertSee('manifest.webmanifest', false)
            ->assertSee('theme-color', false);
    }
}
