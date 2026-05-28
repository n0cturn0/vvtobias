<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteFooterSocial extends Model
{
    protected $table = 'site_footer_social';

    protected $fillable = ['label', 'href', 'is_whatsapp', 'sort_order'];

    protected $casts = ['is_whatsapp' => 'boolean'];
}
