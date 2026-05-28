<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteFooterNav extends Model
{
    protected $table = 'site_footer_nav';

    protected $fillable = ['label', 'href', 'sort_order'];
}
