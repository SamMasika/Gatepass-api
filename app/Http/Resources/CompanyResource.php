<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,

            'address' => $this->address ?? null,
            // 'website' => $this->website ?? null,

            'status' => $this->status,

            // optional: useful metadata
            'users_count' => $this->whenCounted('users'),
            'staff_count' => $this->whenCounted('staff'),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
