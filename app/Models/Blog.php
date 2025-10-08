<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    //
    protected $fillable = [
        "blog_title",
        "blog_description",
        "blog_image",
        "blog_status",
        "author_id",
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
