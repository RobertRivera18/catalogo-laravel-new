<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['name', 'city', 'rating', 'comment', 'photos', 'approved', 'created_at'];
    protected $casts = ['photos' => 'array', 'approved' => 'boolean', 'rating' => 'integer'];
}
