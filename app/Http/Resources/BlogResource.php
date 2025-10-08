<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;

class BlogResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        $imageFullPath = isset($this->blog_image) ? asset('storage/' . $this->blog_image) : null;

        return [
            "id"=> $this->id,
            "blog_title"=> $this->blog_title,
            "blog_description"=> $this->blog_description,
            "blog_image"=> $this->blog_image,
            'blog_image_full_path'=> $imageFullPath,
            'blog_status'=> $this->blog_status,
            'author' => new UserResource($this->whenLoaded('author')),
            "created_date"=> Carbon::parse($this->created_at)->format('Y-m-d'),
            'created_time' => Carbon::parse($this->created_at)->format('H:i A'),
            "updated_date"=> Carbon::parse($this->updated_at)->format('Y-m-d'),
            'updated_time' => Carbon::parse($this->updated_at)->format('H:i A'),
        ];
    }
}
