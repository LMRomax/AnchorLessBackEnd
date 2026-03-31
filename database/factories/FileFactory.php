<?php

namespace Database\Factories;

use App\Enums\FileCategory;
use App\Models\File;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<File>
 */
class FileFactory extends Factory
{
    protected $model = File::class;

    /**
     * Mapping centralisé extension → mime
     */
    private const MIME_MAP = [
        'pdf' => 'application/pdf',
        'jpg' => 'image/jpeg',
        'png' => 'image/png',
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $extension = $this->faker->randomElement(array_keys(self::MIME_MAP));
        $filename = $this->faker->unique()->word();

        return [
            'original_name' => "{$filename}.{$extension}",
            'stored_name' => "{$filename}.{$extension}",
            'path' => "files/{$filename}.{$extension}",
            'mime_type' => self::MIME_MAP[$extension],
            'size' => $this->faker->numberBetween(1024, 4 * 1024 * 1024),
            'category' => $this->faker->randomElement(FileCategory::cases())->value,
        ];
    }

    public function identity(): static
    {
        return $this->state(fn() => [
            'category' => FileCategory::Identity->value,
        ]);
    }

    public function supporting(): static
    {
        return $this->state(fn() => [
            'category' => FileCategory::Supporting->value,
        ]);
    }

    public function forms(): static
    {
        return $this->state(fn() => [
            'category' => FileCategory::Forms->value,
        ]);
    }

    public function image(): static
    {
        return $this->state(function () {
            $extension = $this->faker->randomElement(['jpg', 'png']);

            return [
                'original_name' => "image.{$extension}",
                'stored_name' => "image.{$extension}",
                'path' => "files/image.{$extension}",
                'mime_type' => self::MIME_MAP[$extension],
            ];
        });
    }

    public function pdf(): static
    {
        return $this->state([
            'original_name' => 'document.pdf',
            'stored_name' => 'document.pdf',
            'path' => 'files/document.pdf',
            'mime_type' => self::MIME_MAP['pdf'],
        ]);
    }
}
