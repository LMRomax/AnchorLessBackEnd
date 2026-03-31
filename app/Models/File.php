<?php

namespace App\Models;

use App\Enums\FileCategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class File extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * 
     * @var array<int, string>
     */
    protected $fillable = [
        'original_name',
        'stored_name',
        'path',
        'mime_type',
        'size',
        'category',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => FileCategory::class,
            'size' => 'integer',
        ];
    }

    /**
     * Accessor to get the full URL of the file.
     * Assumes files are stored in a public 'storage' directory.
     *
     * @return string
     */
    public function getUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->path);
    }

    /**
     * Helper method to determine if the file is an image based on its MIME type.
     * 
     * @return bool
     */
    public function isImage(): bool
    {
        return in_array($this->mime_type, ['image/jpeg', 'image/png']);
    }

    /**
     * Appends the 'url' and 'is_image' attributes to the model's array and JSON representations.
     * 
     * @var array<int, string>
     */
    protected $appends = ['url', 'is_image'];

    /**
     * Accessor for the 'is_image' attribute, allowing it to be included in API responses and frontend data.
     * 
     * @return bool
     */
    public function getIsImageAttribute(): bool
    {
        return $this->isImage();
    }
}
