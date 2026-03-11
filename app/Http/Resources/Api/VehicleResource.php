<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VehicleResource extends JsonResource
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
            'customer_id' => $this->customer_id,
            'vin' => $this->vin,
            'year' => $this->year,
            'make' => $this->make,
            'model' => $this->model,
            'trim' => $this->trim,
            'color' => $this->color,
            'license_plate' => $this->license_plate,
            'mileage' => $this->mileage,
            'tire_size_front' => $this->tire_size_front,
            'tire_size_rear' => $this->tire_size_rear,
            'notes' => $this->notes,
            'last_service_date' => $this->last_service_date?->toDateString(),
            'last_service_type' => $this->last_service_type,
            'full_description' => $this->full_description,
            'customer' => new CustomerResource($this->whenLoaded('customer')),
            'photos' => VehiclePhotoResource::collection($this->whenLoaded('photos')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
