<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = ['image_url', 'link', 'order', 'active'];
    protected $casts = ['active' => 'boolean', 'order' => 'integer'];
}
