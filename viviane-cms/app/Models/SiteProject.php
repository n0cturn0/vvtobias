<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteProject extends Model
{
    protected $table = 'site_projects';

    protected $fillable = [
        'size', 'src', 'alt', 'tag', 'year',
        'title', 'description', 'sort_order', 'active',
    ];

    protected $casts = ['active' => 'boolean'];

    public function scopeActive($query)
    {
        return $query->where('active', true)->orderBy('sort_order');
    }
}
