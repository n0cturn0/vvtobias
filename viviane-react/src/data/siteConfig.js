export const siteConfig = {
  brand: {
    initials: 'VT',
    name: 'Viviane Tobias',
    tagline: 'Assessoria • Projetos',
  },

  nav: {
    links: [
      { label: 'Início', href: '#top' },
      { label: 'Sobre', href: '#sobre' },
      { label: 'Projetos', href: '#projetos' },
      { label: 'Contato', href: '#contato' },
    ],
    cta: { label: 'Falar comigo', href: '#contato' },
  },

  hero: {
    eyebrow: 'Assessoria parlamentar • Mato Grosso do Sul',
    role: 'Assessora & Liderança Pública',
    headline:
      'Mais de uma década dedicada à articulação política, ao trabalho de base e à construção de pontes entre pessoas, ideias e governos — sempre com pé no chão e olho no horizonte.',
    ctas: [
      { label: 'Entre em contato', href: '#contato', variant: 'primary' },
      { label: 'Ver projetos', href: '#projetos', variant: 'secondary' },
    ],
    portrait: {
      src: '/assets/principal.jpeg',
      alt: 'Viviane Tobias',
      yearsValue: '12+',
      yearsLabel: 'anos de atuação',
    },
    ticker: [
      'Mato Grosso do Sul',
      'Voz das Comunidades',
      'Projetos com Propósito',
      'Liderança • 2026',
      'Brasil em Movimento',
    ],
    stats: [
      { value: '120', accent: '+', label: 'Projetos articulados em comunidades' },
      { value: '42', accent: '', label: 'Municípios atendidos no MS' },
      { value: '8k', accent: '+', label: 'Famílias impactadas diretamente' },
      { value: '100', accent: '%', label: 'Compromisso público & transparência' },
    ],
  },

  about: {
    sectionLabel: '— 01 / Sobre mim',
    title: { before: 'Trajetória', em: 'feita de', after: 'presença, escuta e ação.' },
    lede: 'Sou Viviane Tobias — assessora política, articuladora e moradora apaixonada pelo Mato Grosso do Sul. Acredito que política séria se faz pertinho de quem vive a realidade.',
    paragraphs: [
      'Há mais de uma década atuo na ponte entre lideranças, gabinetes e comunidades, transformando demandas em projetos concretos. Trabalho com transparência, técnica e respeito — sem perder o calor humano que é a marca do nosso estado.',
      'Meu compromisso é com a articulação responsável, com o desenvolvimento regional e com o fortalecimento de pautas que importam: segurança, família, geração de renda e o agronegócio sustentável que move o Brasil.',
    ],
    signature: 'Viviane Tobias',
    visual: {
      src: '/assets/tobia.png',
      alt: 'Viviane em evento',
    },
    quote: {
      text: '"Lugar de mulher é onde ela decidir estar — e o meu é ao lado de quem precisa."',
      source: '— Viviane Tobias',
    },
  },

  projects: {
    sectionLabel: '— 02 / Projetos realizados',
    title: { before: 'Trabalho', em: 'que vira', after: 'história no território.' },
    items: [
      {
        id: 1,
        size: 'big',
        src: '/assets/projeto-1.avif',
        alt: 'Projeto comunitário',
        tag: 'Comunidade',
        year: '2025',
        title: 'Caminhos do Pantanal',
        description:
          'Articulação de programa de assistência social em 12 municípios pantaneiros, beneficiando mais de 3 mil famílias com acesso a serviços essenciais.',
      },
      {
        id: 2,
        size: 'med',
        src: '/assets/projeto-2.avif',
        alt: 'Mulheres líderes',
        tag: 'Liderança',
        year: '2024',
        title: 'Mulheres que Movem',
        description: 'Encontros formativos para lideranças femininas em todas as regiões do MS.',
      },
      {
        id: 3,
        size: 'med',
        src: '/assets/projeto-3.jpg',
        alt: 'Encontro político',
        tag: 'Diálogo',
        year: '2024',
        title: 'Escuta Itinerante',
        description: 'Mais de 60 encontros públicos pelo interior — política que ouve antes de falar.',
      },
      {
        id: 4,
        size: 'big',
        src: '/assets/projeto-4.webp',
        alt: 'Agronegócio',
        tag: 'Desenvolvimento',
        year: '2023',
        title: 'Agro com Propósito',
        description:
          'Plataforma de articulação entre produtores rurais e gabinetes — pautas técnicas que viram política pública para o setor que move o estado.',
      },
      {
        id: 5,
        size: 'tall',
        src: '/assets/evento-2.jpg',
        alt: 'Evento',
        tag: 'Comunicação',
        year: '2025',
        title: 'Mídia & Voz',
        description:
          'Participações em rádios e podcasts regionais discutindo pautas que importam para o MS.',
      },
      {
        id: 6,
        size: 'wide',
        src: '/assets/evento-3.jpg',
        alt: 'Manifestação',
        tag: 'Mobilização',
        year: '2024',
        title: 'Brasil nas Ruas',
        description:
          'Mobilização cívica em apoio às pautas conservadoras — presença e voz nas grandes manifestações nacionais.',
      },
    ],
  },

  contact: {
    sectionLabel: '— 03 / Contato direto',
    title: { before: 'Vamos', em: 'conversar', after: 'sobre o que importa.' },
    whatsapp: {
      groupUrl: 'https://chat.whatsapp.com/seulinkdogrupo',
      eyebrow: 'Comunidade oficial',
      title: 'Entre no meu grupo do WhatsApp',
      cta: 'Entrar no grupo',
      helper: 'Aponte a câmera do celular ou toque no botão',
    },
  },

  footer: {
    description:
      'Articulação política, escuta ativa e trabalho de base no Mato Grosso do Sul. Política séria começa perto de quem vive a realidade.',
    nav: [
      { label: 'Início', href: '#top' },
      { label: 'Sobre', href: '#sobre' },
      { label: 'Projetos', href: '#projetos' },
      { label: 'Contato', href: '#contato' },
    ],
    social: [
      { label: 'Instagram', href: '#' },
      { label: 'LinkedIn', href: '#' },
      { label: 'YouTube', href: '#' },
      { label: 'WhatsApp', href: 'whatsapp', isWhatsApp: true },
    ],
    copyright: '© 2026 Viviane Tobias — Todos os direitos reservados.',
    location: 'Campo Grande / MS — Brasil',
  },
};
