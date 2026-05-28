<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteContact extends Model
{
    protected $table = 'site_contact';

    protected $fillable = [
        'section_label', 'title_before', 'title_em', 'title_after',
        'wa_group_url', 'wa_eyebrow', 'wa_title', 'wa_cta', 'wa_helper',
    ];
}
