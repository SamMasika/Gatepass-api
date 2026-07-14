<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StaffResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'firstname' => $this->firstname,
            'middlename' => $this->middlename,
            'lastname' => $this->lastname,
            'full_name' => trim($this->firstname . ' ' . $this->middlename . ' ' . $this->lastname),

            'email' => $this->email,
            'phone' => $this->phone,
            'position' => $this->position,

            'section' => [
                'id' => $this->section?->id,
                'name' => $this->section?->name,
            ],

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
