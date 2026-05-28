<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SiteBrand;
use App\Models\SiteHero;
use App\Models\SiteHeroTicker;
use App\Models\SiteHeroStat;
use App\Models\SiteAbout;
use App\Models\SiteProjectsHeader;
use App\Models\SiteProject;
use App\Models\SiteContact;
use App\Models\SiteFooter;
use App\Models\SiteFooterNav;
use App\Models\SiteFooterSocial;

class SiteConfigController extends Controller
{
    public function index()
    {
        $brand   = SiteBrand::first();
        $hero    = SiteHero::first();
        $about   = SiteAbout::first();
        $contact = SiteContact::first();
        $footer  = SiteFooter::first();
        $projHeader = SiteProjectsHeader::first();

        return response()->json([
            'brand' => [
                'initials' => $brand->initials,
                'name'     => $brand->name,
                'tagline'  => $brand->tagline,
            ],

            'nav' => [
                'links' => [
                    ['label' => 'Início',   'href' => '#top'],
                    ['label' => 'Sobre',    'href' => '#sobre'],
                    ['label' => 'Projetos', 'href' => '#projetos'],
                    ['label' => 'Contato',  'href' => '#contato'],
                ],
                'cta' => ['label' => 'Falar comigo', 'href' => '#contato'],
            ],

            'hero' => [
                'eyebrow'  => $hero->eyebrow,
                'role'     => $hero->role,
                'headline' => $hero->headline,
                'ctas' => [
                    ['label' => $hero->cta_primary_label,   'href' => $hero->cta_primary_href,   'variant' => 'primary'],
                    ['label' => $hero->cta_secondary_label, 'href' => $hero->cta_secondary_href, 'variant' => 'secondary'],
                ],
                'portrait' => [
                    'src'        => $hero->portrait_src,
                    'alt'        => $hero->portrait_alt,
                    'yearsValue' => $hero->years_value,
                    'yearsLabel' => $hero->years_label,
                ],
                'ticker' => SiteHeroTicker::orderBy('sort_order')->pluck('text'),
                'stats'  => SiteHeroStat::orderBy('sort_order')->get()->map(fn($s) => [
                    'value'  => $s->value,
                    'accent' => $s->accent,
                    'label'  => $s->label,
                ]),
            ],

            'about' => [
                'sectionLabel' => $about->section_label,
                'title' => [
                    'before' => $about->title_before,
                    'em'     => $about->title_em,
                    'after'  => $about->title_after,
                ],
                'lede'       => $about->lede,
                'paragraphs' => array_filter([$about->paragraph_1, $about->paragraph_2]),
                'signature'  => $about->signature,
                'visual'     => ['src' => $about->visual_src, 'alt' => $about->visual_alt],
                'quote'      => ['text' => $about->quote_text, 'source' => $about->quote_source],
            ],

            'projects' => [
                'sectionLabel' => $projHeader->section_label,
                'title' => [
                    'before' => $projHeader->title_before,
                    'em'     => $projHeader->title_em,
                    'after'  => $projHeader->title_after,
                ],
                'items' => SiteProject::active()->get()->map(fn($p) => [
                    'id'          => $p->id,
                    'size'        => $p->size,
                    'src'         => $p->src,
                    'alt'         => $p->alt,
                    'tag'         => $p->tag,
                    'year'        => $p->year,
                    'title'       => $p->title,
                    'description' => $p->description,
                ]),
            ],

            'contact' => [
                'sectionLabel' => $contact->section_label,
                'title' => [
                    'before' => $contact->title_before,
                    'em'     => $contact->title_em,
                    'after'  => $contact->title_after,
                ],
                'whatsapp' => [
                    'groupUrl' => $contact->wa_group_url,
                    'eyebrow'  => $contact->wa_eyebrow,
                    'title'    => $contact->wa_title,
                    'cta'      => $contact->wa_cta,
                    'helper'   => $contact->wa_helper,
                ],
            ],

            'footer' => [
                'description' => $footer->description,
                'nav'         => SiteFooterNav::orderBy('sort_order')->get()->map(fn($n) => [
                    'label' => $n->label,
                    'href'  => $n->href,
                ]),
                'social' => SiteFooterSocial::orderBy('sort_order')->get()->map(fn($s) => [
                    'label'       => $s->label,
                    'href'        => $s->href,
                    'isWhatsApp'  => $s->is_whatsapp,
                ]),
                'copyright' => $footer->copyright,
                'location'  => $footer->location,
            ],
        ]);
    }
}
