<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteHeroTicker extends Model
{
    protected $table = 'site_hero_tickers';

    protected $fillable = ['text', 'sort_order'];
}
