<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'first_name' => $this->first_name,
            'middle_name' => $this->middle_name,
            'last_name' => $this->last_name,
            'full_name' => trim($this->first_name . ' ' . $this->middle_name . ' ' . $this->last_name),
            'phone' => $this->phone,
            'email' => $this->email,
            'section' => [
                'id' => $this->section?->id,
                'name' => $this->section?->name,
            ],
            'status' => $this->status,
            'roles' => RoleResource::collection($this->roles),
            'lastLogin' => $this->last_login_at,
            'loginCount' => $this->login_count,
            'current_gate' => $this->current_gate,
            'lastLoginIp' => $this->last_login_ip,
            'is_password_changed' => $this->is_password_changed,
        ];
    }
}
