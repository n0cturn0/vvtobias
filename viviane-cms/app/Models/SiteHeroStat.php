<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteHeroStat extends Model
{
    protected $table = 'site_hero_stats';

    protected $fillable = ['value', 'accent', 'label', 'sort_order'];
}
