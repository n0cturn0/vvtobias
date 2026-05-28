<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteHero extends Model
{
    protected $table = 'site_hero';

    protected $fillable = [
        'eyebrow', 'role', 'headline',
        'portrait_src', 'portrait_alt', 'years_value', 'years_label',
        'cta_primary_label', 'cta_primary_href',
        'cta_secondary_label', 'cta_secondary_href',
    ];
}
