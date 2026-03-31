<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'original_name' => $this->original_name,
            'mime_type' => $this->mime_type,
            'size' => $this->size,
            'category' => $this->category->value,
            'category_label' => $this->category->label(),
            'url' => $this->url,
            'is_image' => $this->is_image,
            'uploaded_at' => $this->created_at->toISOString(),
        ];
    }
}
