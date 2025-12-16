<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplicationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "category" => $this->category,
            "company" => $this->company,
            "address" => $this->address,
            "date" => $this->apply_society->date,
            "notes" => $this->apply_society->notes,
            "positions" => $this->whenLoaded('apply_positions', function () {
                return $this->apply_positions->map(function ($applyPosition) {
                    return [
                        "position_id" => $applyPosition->position->id,
                        "position" => $applyPosition->position->position,
                        "status" => $applyPosition->status,
                        "notes" => $applyPosition->apply_society->notes ?? null,
                    ];
                });
            }),
        ];
    }
}
