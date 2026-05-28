<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteProjectsHeader extends Model
{
    protected $table = 'site_projects_header';

    protected $fillable = ['section_label', 'title_before', 'title_em', 'title_after'];
}
