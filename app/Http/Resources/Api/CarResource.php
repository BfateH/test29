<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CarResource extends JsonResource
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
            'model' => CarModelResource::make($this->model)->resolve(),
            'brand' => CarBrandResource::make($this->brand)->resolve(),
            'release_year' => $this->release_year,
            'mileage' => $this->mileage,
            'color' => $this->color,
        ];
    }
}
