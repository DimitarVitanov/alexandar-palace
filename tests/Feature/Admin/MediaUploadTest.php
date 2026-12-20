<?php

namespace Tests\Feature\Admin;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaUploadTest extends AdminTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('paradise');
    }

    public function test_admin_can_upload_an_image(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 10));

        $response = $this->actingAs($this->admin())
            ->postJson('/admin/media/upload', [
                'file' => UploadedFile::fake()->image('Lobby Night View.JPG', 1200, 630),
            ])
            ->assertCreated()
            ->assertJsonStructure(['path', 'url', 'size']);

        $path = $response->json('path');

        $this->assertMatchesRegularExpression('#^uploads/2026/12/lobby-night-view-[a-z0-9]{6}\.jpg$#', $path);
        Storage::disk('paradise')->assertExists($path);
        $this->assertSame(asset('assets/paradise/'.$path), $response->json('url'));
    }

    public function test_non_images_and_large_files_are_rejected(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->postJson('/admin/media/upload', ['file' => UploadedFile::fake()->create('script.php', 10, 'text/x-php')])
            ->assertUnprocessable();

        $this->actingAs($admin)
            ->postJson('/admin/media/upload', ['file' => UploadedFile::fake()->create('vector.svg', 5, 'image/svg+xml')])
            ->assertUnprocessable();

        $this->actingAs($admin)
            ->postJson('/admin/media/upload', ['file' => UploadedFile::fake()->image('huge.jpg')->size(9000)])
            ->assertUnprocessable();

        $this->actingAs($admin)->postJson('/admin/media/upload', [])->assertUnprocessable();

        // Plain multipart (what fetch() sends) also gets JSON, never a redirect
        $this->actingAs($admin)
            ->post('/admin/media/upload', ['file' => UploadedFile::fake()->create('notes.txt', 1, 'text/plain')], ['Accept' => 'application/json'])
            ->assertStatus(422)
            ->assertJsonStructure(['message', 'errors' => ['file']]);

        $this->assertSame([], Storage::disk('paradise')->allFiles());
    }

    public function test_guests_and_non_admins_cannot_upload(): void
    {
        $file = UploadedFile::fake()->image('x.png');

        $this->post('/admin/media/upload', ['file' => $file])->assertRedirect('/login');
        $this->actingAs($this->nonAdmin())->post('/admin/media/upload', ['file' => $file])->assertRedirect('/');

        $this->assertSame([], Storage::disk('paradise')->allFiles());
    }

    public function test_real_disk_writes_under_public_assets_paradise_uploads(): void
    {
        // Use the real (unfaked) disk configuration to prove the location the frontend serves from.
        $root = config('filesystems.disks.paradise.root');

        $this->assertSame(public_path('assets/paradise'), $root);
        $this->assertStringEndsWith('/assets/paradise', config('filesystems.disks.paradise.url'));
    }
}
