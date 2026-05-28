<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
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

class SiteConfigSeeder extends Seeder
{
    public function run(): void
    {
        SiteBrand::truncate();
        SiteBrand::create([
            'initials' => 'VT',
            'name'     => 'Viviane Tobias',
            'tagline'  => 'Assessoria • Projetos',
        ]);

        SiteHero::truncate();
        SiteHero::create([
            'eyebrow'              => 'Assessoria parlamentar • Mato Grosso do Sul',
            'role'                 => 'Assessora & Liderança Pública',
            'headline'             => 'Mais de uma década dedicada à articulação política, ao trabalho de base e à construção de pontes entre pessoas, ideias e governos — sempre com pé no chão e olho no horizonte.',
            'portrait_src'         => '/assets/principal.jpeg',
            'portrait_alt'         => 'Viviane Tobias',
            'years_value'          => '12+',
            'years_label'          => 'anos de atuação',
            'cta_primary_label'    => 'Entre em contato',
            'cta_primary_href'     => '#contato',
            'cta_secondary_label'  => 'Ver projetos',
            'cta_secondary_href'   => '#projetos',
        ]);

        SiteHeroTicker::truncate();
        foreach ([
            'Mato Grosso do Sul',
            'Voz das Comunidades',
            'Projetos com Propósito',
            'Liderança • 2026',
            'Brasil em Movimento',
        ] as $i => $text) {
            SiteHeroTicker::create(['text' => $text, 'sort_order' => $i]);
        }

        SiteHeroStat::truncate();
        foreach ([
            ['value' => '120', 'accent' => '+', 'label' => 'Projetos articulados em comunidades'],
            ['value' => '42',  'accent' => '',  'label' => 'Municípios atendidos no MS'],
            ['value' => '8k',  'accent' => '+', 'label' => 'Famílias impactadas diretamente'],
            ['value' => '100', 'accent' => '%', 'label' => 'Compromisso público & transparência'],
        ] as $i => $stat) {
            SiteHeroStat::create(array_merge($stat, ['sort_order' => $i]));
        }

        SiteAbout::truncate();
        SiteAbout::create([
            'section_label' => '— 01 / Sobre mim',
            'title_before'  => 'Trajetória',
            'title_em'      => 'feita de',
            'title_after'   => 'presença, escuta e ação.',
            'lede'          => 'Sou Viviane Tobias — assessora política, articuladora e moradora apaixonada pelo Mato Grosso do Sul. Acredito que política séria se faz pertinho de quem vive a realidade.',
            'paragraph_1'   => 'Há mais de uma década atuo na ponte entre lideranças, gabinetes e comunidades, transformando demandas em projetos concretos. Trabalho com transparência, técnica e respeito — sem perder o calor humano que é a marca do nosso estado.',
            'paragraph_2'   => 'Meu compromisso é com a articulação responsável, com o desenvolvimento regional e com o fortalecimento de pautas que importam: segurança, família, geração de renda e o agronegócio sustentável que move o Brasil.',
            'signature'     => 'Viviane Tobias',
            'visual_src'    => '/assets/tobia.png',
            'visual_alt'    => 'Viviane em evento',
            'quote_text'    => '"Lugar de mulher é onde ela decidir estar — e o meu é ao lado de quem precisa."',
            'quote_source'  => '— Viviane Tobias',
        ]);

        SiteProjectsHeader::truncate();
        SiteProjectsHeader::create([
            'section_label' => '— 02 / Projetos realizados',
            'title_before'  => 'Trabalho',
            'title_em'      => 'que vira',
            'title_after'   => 'história no território.',
        ]);

        SiteProject::truncate();
        foreach ([
            ['size' => 'big',  'src' => '/assets/projeto-1.avif', 'alt' => 'Projeto comunitário', 'tag' => 'Comunidade',   'year' => '2025', 'title' => 'Caminhos do Pantanal',  'description' => 'Articulação de programa de assistência social em 12 municípios pantaneiros, beneficiando mais de 3 mil famílias com acesso a serviços essenciais.'],
            ['size' => 'med',  'src' => '/assets/projeto-2.avif', 'alt' => 'Mulheres líderes',    'tag' => 'Liderança',    'year' => '2024', 'title' => 'Mulheres que Movem',    'description' => 'Encontros formativos para lideranças femininas em todas as regiões do MS.'],
            ['size' => 'med',  'src' => '/assets/projeto-3.jpg',  'alt' => 'Encontro político',   'tag' => 'Diálogo',      'year' => '2024', 'title' => 'Escuta Itinerante',     'description' => 'Mais de 60 encontros públicos pelo interior — política que ouve antes de falar.'],
            ['size' => 'big',  'src' => '/assets/projeto-4.webp', 'alt' => 'Agronegócio',         'tag' => 'Desenvolvimento','year' => '2023', 'title' => 'Agro com Propósito',   'description' => 'Plataforma de articulação entre produtores rurais e gabinetes — pautas técnicas que viram política pública para o setor que move o estado.'],
            ['size' => 'tall', 'src' => '/assets/evento-2.jpg',   'alt' => 'Evento',              'tag' => 'Comunicação',  'year' => '2025', 'title' => 'Mídia & Voz',           'description' => 'Participações em rádios e podcasts regionais discutindo pautas que importam para o MS.'],
            ['size' => 'wide', 'src' => '/assets/evento-3.jpg',   'alt' => 'Manifestação',        'tag' => 'Mobilização',  'year' => '2024', 'title' => 'Brasil nas Ruas',       'description' => 'Mobilização cívica em apoio às pautas conservadoras — presença e voz nas grandes manifestações nacionais.'],
        ] as $i => $project) {
            SiteProject::create(array_merge($project, ['sort_order' => $i, 'active' => true]));
        }

        SiteContact::truncate();
        SiteContact::create([
            'section_label' => '— 03 / Contato direto',
            'title_before'  => 'Vamos',
            'title_em'      => 'conversar',
            'title_after'   => 'sobre o que importa.',
            'wa_group_url'  => 'https://chat.whatsapp.com/seulinkdogrupo',
            'wa_eyebrow'    => 'Comunidade oficial',
            'wa_title'      => 'Entre no meu grupo do WhatsApp',
            'wa_cta'        => 'Entrar no grupo',
            'wa_helper'     => 'Aponte a câmera do celular ou toque no botão',
        ]);

        SiteFooter::truncate();
        SiteFooter::create([
            'description' => 'Articulação política, escuta ativa e trabalho de base no Mato Grosso do Sul. Política séria começa perto de quem vive a realidade.',
            'copyright'   => '© 2026 Viviane Tobias — Todos os direitos reservados.',
            'location'    => 'Campo Grande / MS — Brasil',
        ]);

        SiteFooterNav::truncate();
        foreach ([
            ['label' => 'Início',   'href' => '#top'],
            ['label' => 'Sobre',    'href' => '#sobre'],
            ['label' => 'Projetos', 'href' => '#projetos'],
            ['label' => 'Contato',  'href' => '#contato'],
        ] as $i => $link) {
            SiteFooterNav::create(array_merge($link, ['sort_order' => $i]));
        }

        SiteFooterSocial::truncate();
        foreach ([
            ['label' => 'Instagram', 'href' => '#',          'is_whatsapp' => false],
            ['label' => 'LinkedIn',  'href' => '#',          'is_whatsapp' => false],
            ['label' => 'YouTube',   'href' => '#',          'is_whatsapp' => false],
            ['label' => 'WhatsApp',  'href' => 'whatsapp',   'is_whatsapp' => true],
        ] as $i => $social) {
            SiteFooterSocial::create(array_merge($social, ['sort_order' => $i]));
        }
    }
}

