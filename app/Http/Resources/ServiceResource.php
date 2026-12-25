<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'category' => $this->whenLoaded('category', fn () => $this->category?->name),
            'excerpt' => $this->excerpt,
            'description' => $this->description,
            'image' => media($this->image),
            'icon' => media($this->icon),
            'price' => (float) $this->price,
            'price_unit' => $this->price_unit,
            'duration' => $this->duration,
            'is_featured' => (bool) $this->is_featured,
        ];
    }
}
