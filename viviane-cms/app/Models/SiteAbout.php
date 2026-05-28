<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteAbout extends Model
{
    protected $table = 'site_about';

    protected $fillable = [
        'section_label', 'title_before', 'title_em', 'title_after',
        'lede', 'paragraph_1', 'paragraph_2', 'signature',
        'visual_src', 'visual_alt', 'quote_text', 'quote_source',
    ];
}
