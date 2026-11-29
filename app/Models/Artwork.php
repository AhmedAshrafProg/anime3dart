<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artwork extends Model
{
    protected $fillable = ['title', 'description', 'category', 'image_path', 'is_featured'];

    protected $casts = ['is_featured' => 'boolean'];
}
