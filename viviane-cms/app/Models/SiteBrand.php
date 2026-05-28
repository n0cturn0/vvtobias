<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteBrand extends Model
{
    protected $table = 'site_brand';

    protected $fillable = ['initials', 'name', 'tagline'];
}
