<?php

namespace Tests\Feature;

use App\Enums\FileCategory;
use App\Models\File;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Fake the public disk — no real files written during tests
        Storage::fake('public');
    }

    public function test_index_returns_files_grouped_by_category(): void
    {
        File::factory()->identity()->count(2)->create();
        File::factory()->supporting()->count(1)->create();

        $response = $this->getJson('/api/files');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'identity'   => ['label', 'files'],
                    'supporting' => ['label', 'files'],
                    'forms'      => ['label', 'files'],
                ],
                'categories',
            ]);

        $response->assertJsonCount(2, 'data.identity.files');
        $response->assertJsonCount(1, 'data.supporting.files');
        $response->assertJsonCount(0, 'data.forms.files');
    }

    public function test_index_returns_empty_groups_when_no_files(): void
    {
        $response = $this->getJson('/api/files');

        $response->assertOk();
        $response->assertJsonCount(0, 'data.identity.files')
            ->assertJsonCount(0, 'data.supporting.files')
            ->assertJsonCount(0, 'data.forms.files');
    }

    public function test_index_includes_category_options_for_ui(): void
    {
        $response = $this->getJson('/api/files');

        $response->assertJsonStructure([
            'categories' => [
                ['value', 'label']
            ]
        ]);
    }

    public function test_store_uploads_a_valid_pdf(): void
    {
        $file = UploadedFile::fake()->create('passport.pdf', 500, 'application/pdf');

        $response = $this->postJson('/api/files', [
            'file'     => $file,
            'category' => FileCategory::Identity->value,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.original_name', 'passport.pdf')
            ->assertJsonPath('data.category', 'identity');

        $this->assertDatabaseHas('files', [
            'original_name' => 'passport.pdf',
        ]);

        $this->assertDatabaseCount('files', 1);

        // Assert file actually exists on the fake disk
        Storage::disk('public')->assertExists(
            File::first()->path
        );
    }

    public function test_store_uploads_a_valid_image(): void
    {
        $file = UploadedFile::fake()->image('photo.jpg');

        $response = $this->postJson('/api/files', [
            'file'     => $file,
            'category' => FileCategory::Supporting->value,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.mime_type', 'image/jpeg');
    }

    public function test_store_rejects_invalid_file_type(): void
    {
        $file = UploadedFile::fake()->create('malware.exe', 100, 'application/octet-stream');

        $response = $this->postJson('/api/files', [
            'file'     => $file,
            'category' => FileCategory::Identity->value,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['file'])
            ->assertStatus(422);;

        $this->assertDatabaseCount('files', 0);
    }

    public function test_store_rejects_file_exceeding_4mb(): void
    {
        // 4097 KB > 4 MB limit
        $file = UploadedFile::fake()->create('big.pdf', 4097, 'application/pdf');

        $response = $this->postJson('/api/files', [
            'file'     => $file,
            'category' => FileCategory::Forms->value,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['file']);
    }

    public function test_store_rejects_invalid_category(): void
    {
        $file = UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf');

        $response = $this->postJson('/api/files', [
            'file'     => $file,
            'category' => 'not-a-valid-category',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['category']);
    }

    public function test_store_requires_file_and_category(): void
    {
        $response = $this->postJson('/api/files', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['file', 'category']);
    }

    public function test_destroy_deletes_file_from_db_and_disk(): void
    {
        $file = UploadedFile::fake()->create('to-delete.pdf', 200, 'application/pdf');

        $upload = $this->postJson('/api/files', [
            'file'     => $file,
            'category' => FileCategory::Forms->value,
        ]);

        $id   = $upload->json('data.id');
        $path = File::find($id)->path;

        $response = $this->deleteJson("/api/files/{$id}");

        $response->assertOk()
            ->assertJsonPath('message', 'File deleted successfully.');

        $this->assertDatabaseMissing('files', ['id' => $id]);
        $this->assertNotNull($path);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_destroy_returns_404_for_unknown_id(): void
    {
        $response = $this->deleteJson('/api/files/9999');

        $response->assertNotFound();
    }
}
