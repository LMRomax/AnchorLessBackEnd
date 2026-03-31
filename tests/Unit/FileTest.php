<?php

namespace Tests\Unit;

use App\Enums\FileCategory;
use App\Models\File;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FileTest extends TestCase
{
    use RefreshDatabase;

    public function test_enum_has_three_cases(): void
    {
        $this->assertCount(3, FileCategory::cases());
    }

    public function test_enum_labels_are_human_readable(): void
    {
        $this->assertSame('Identity Documents', FileCategory::Identity->label());
        $this->assertSame('Supporting Documents', FileCategory::Supporting->label());
        $this->assertSame('Official Forms', FileCategory::Forms->label());
    }

    public function test_options_returns_value_and_label_pairs(): void
    {
        $this->assertSame([
            ['value' => 'identity', 'label' => 'Identity Documents'],
            ['value' => 'supporting', 'label' => 'Supporting Documents'],
            ['value' => 'forms', 'label' => 'Official Forms'],
        ], FileCategory::options());
    }

    public function test_category_is_cast_to_enum(): void
    {
        $file = File::factory()->identity()->create();

        $this->assertInstanceOf(FileCategory::class, $file->category);
        $this->assertSame(FileCategory::Identity, $file->category);
        $this->assertSame('identity', $file->getRawOriginal('category'));
    }

    public function test_size_is_cast_to_integer(): void
    {
        $file = File::factory()->create(['size' => '204800']);

        $this->assertIsInt($file->size);
        $this->assertSame(204800, $file->size);
    }

    public function test_is_image_returns_true_for_jpeg(): void
    {
        $file = File::factory()->make(['mime_type' => 'image/jpeg']);

        $this->assertTrue($file->isImage());
    }

    public function test_is_image_returns_true_for_png(): void
    {
        $file = File::factory()->make(['mime_type' => 'image/png']);

        $this->assertTrue($file->isImage());
    }

    public function test_is_image_returns_false_for_pdf(): void
    {
        $file = File::factory()->make(['mime_type' => 'application/pdf']);

        $this->assertFalse($file->isImage());
    }

    public function test_url_attribute_returns_valid_storage_url(): void
    {
        $file = File::factory()->create();

        $this->assertNotEmpty($file->url);
        $this->assertStringContainsString('/storage/', $file->url);
    }

    public function test_is_image_accessor_is_appended(): void
    {
        $file = File::factory()->create(['mime_type' => 'image/jpeg']);

        $array = $file->toArray();

        $this->assertArrayHasKey('is_image', $array);
        $this->assertTrue($array['is_image']);
    }
}