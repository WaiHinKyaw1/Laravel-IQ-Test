<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceStatusHistoryResource extends JsonResource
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
            'status' => new StatusResource($this->whenLoaded('status')),
            'changed_by' => $this->whenLoaded('changedBy', function() {
                return [
                    'id' => $this->changedBy->id,
                    'name' => $this->changedBy->name,
                    'email' => $this->changedBy->email,
                ];
            }),
            'notes' => $this->notes,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
