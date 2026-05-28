<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteFooter extends Model
{
    protected $table = 'site_footer';

    protected $fillable = ['description', 'copyright', 'location'];
}
