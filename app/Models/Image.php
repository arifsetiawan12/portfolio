<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $fillable = [
        'type',
        'title',
        'description',
        'filename',
        'path',
        'order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getUrlAttribute()
    {
        return asset('storage/' . $this->path);
    }
}
