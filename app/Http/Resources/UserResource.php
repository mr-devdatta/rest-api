<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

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
            'user_name' => $this->name,
            'user_email' => $this->email,
            'user_status' => "Active",
            'created_date' => Carbon::parse($this->created_at)->format('Y-m-d'),
            'created_time' => Carbon::parse($this->created_at)->format('H:i:s'),
            'updated_date' => Carbon::parse($this->updated_at)->format('Y-m-d'),
            'updated_time' => Carbon::parse($this->updated_at)->format('H:i:s'),
        ];
    }
}
