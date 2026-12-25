<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SliderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'subtitle' => $this->subtitle,
            'title' => $this->title,
            'text' => $this->text,
            'image' => media($this->image),
            'btn_text' => $this->btn_text,
            'btn_url' => $this->btn_url,
        ];
    }
}
