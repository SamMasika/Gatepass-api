<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GatePassResource extends JsonResource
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
            "pass_number" => $this->pass_number,
            "id_number" => $this->id_number,
            "valid_from" => $this->valid_from,
            "valid_to" => $this->valid_to,
            "time_in" => $this->time_in,
            "time_out" => $this->time_out,
            "workflow_status" => $this->workflow_status,
            "operation_status" => $this->operation_status,
            "current_gate" => $this->current_gate,
            "flow" => $this->flow,
            "is_multi_day" => $this->is_multi_day,
            "created_at" => $this->created_at,
            "updated_at" => $this->updated_at,
            "contact_person" => $this->contact_person,
            "contact_mobile" => $this->contact_mobile,

            // 🔹 Created By
            "created_by" => [
                "id" => $this->createdBy?->id,
                "name" => $this->createdBy?->first_name . ' ' . $this->createdBy?->last_name,
                "phone" => $this->createdBy?->phone,
                "email" => $this->createdBy?->email,
            ],

            // 🔹 Company
            "company" => [
                "id" => $this->company?->id,
                "name" => $this->company?->name,
                "email" => $this->company?->email,
                "phone" => $this->company?->phone,
                "address" => $this->company?->address,
            ],

            // 🔹 Visit Purpose
            "purpose" => [
                "id" => $this->visitPurpose?->id,
                "name" => $this->visitPurpose?->name,
            ],

            // 🔹 NEW: Access Areas (IMPORTANT)
            "access_areas" => $this->accessAreas->map(function ($area) {
                return [
                    "id" => $area->id,
                    "name" => $area->name,
                    "code" => $area->code,
                ];
            }),

            // 🔹 Visitors
            "visitors" => $this->visitors->map(function ($visitor) {
                return [
                    "id" => $visitor->id,
                    "first_name" => $visitor->first_name,
                    "last_name" => $visitor->last_name,
                    "phone" => $visitor->phone,
                    "id_number" => $visitor->id_number,
                    "company" => $visitor->company?->name,

                    // 🔹 Visitor transactions
                    "transactions" => $visitor->todayTransactions->map(function ($tx) {
                        return [
                            "transaction_date" => $tx->transaction_date,
                            "checkin_status" => $tx->checkin_status,
                            "checkout_status" => $tx->checkout_status,
                            "current_gate" => $tx->current_gate,
                        ];
                    }),
                ];
            }),
        ];
    }
}
