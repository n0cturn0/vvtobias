<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Painel') — Viviane CMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, -apple-system, sans-serif; background: #f4f4f5; color: #18181b; }
        .cms-shell { display: flex; min-height: 100vh; }

        /* Sidebar */
        .cms-sidebar { width: 240px; flex-shrink: 0; background: #18181b; color: #e4e4e7; display: flex; flex-direction: column; }
        .cms-sidebar-brand { padding: 20px 20px 16px; border-bottom: 1px solid #3f3f46; }
        .cms-sidebar-brand .mark { display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; background: #009C3B; border-radius: 8px; font-weight: 700; font-size: 13px; color: #fff; margin-bottom: 8px; }
        .cms-sidebar-brand strong { display: block; font-size: 14px; }
        .cms-sidebar-brand small { font-size: 11px; color: #71717a; }
        .cms-sidebar-nav { flex: 1; padding: 12px 0; overflow-y: auto; }
        .cms-sidebar-nav .nav-group { padding: 8px 14px 4px; font-size: 10px; text-transform: uppercase; letter-spacing: .08em; color: #71717a; }
        .cms-sidebar-nav a { display: flex; align-items: center; gap: 8px; padding: 8px 14px; font-size: 13px; color: #a1a1aa; text-decoration: none; border-radius: 6px; margin: 1px 8px; transition: all .15s; }
        .cms-sidebar-nav a:hover { background: #27272a; color: #e4e4e7; }
        .cms-sidebar-nav a.active { background: #27272a; color: #fff; }
        .cms-sidebar-nav a .dot { width: 6px; height: 6px; border-radius: 50%; background: #009C3B; flex-shrink: 0; }
        .cms-sidebar-footer { padding: 12px 16px; border-top: 1px solid #3f3f46; }
        .cms-sidebar-footer a { font-size: 12px; color: #71717a; text-decoration: none; }
        .cms-sidebar-footer a:hover { color: #e4e4e7; }

        /* Main */
        .cms-main { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .cms-header { background: #fff; border-bottom: 1px solid #e4e4e7; padding: 14px 24px; display: flex; align-items: center; justify-content: space-between; }
        .cms-header h1 { margin: 0; font-size: 18px; font-weight: 600; }
        .cms-content { flex: 1; padding: 24px; max-width: 900px; }

        /* Components */
        .card { background: #fff; border: 1px solid #e4e4e7; border-radius: 10px; padding: 24px; margin-bottom: 20px; }
        .card h2 { margin: 0 0 20px; font-size: 15px; font-weight: 600; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 13px; font-weight: 500; margin-bottom: 6px; color: #3f3f46; }
        .form-group input, .form-group textarea, .form-group select { width: 100%; padding: 8px 12px; border: 1px solid #d4d4d8; border-radius: 6px; font-size: 14px; font-family: inherit; background: #fafafa; transition: border-color .15s; }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus { outline: none; border-color: #009C3B; background: #fff; }
        .form-group textarea { resize: vertical; min-height: 80px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px; border: none; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; text-decoration: none; transition: all .15s; }
        .btn-primary { background: #009C3B; color: #fff; }
        .btn-primary:hover { background: #007e30; }
        .btn-secondary { background: #e4e4e7; color: #18181b; }
        .btn-secondary:hover { background: #d4d4d8; }
        .btn-danger { background: #fee2e2; color: #dc2626; }
        .btn-danger:hover { background: #fecaca; }
        .btn-sm { padding: 5px 12px; font-size: 12px; }
        .alert-success { background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; }
        .alert-error { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; }
        .img-preview { max-width: 200px; max-height: 120px; object-fit: cover; border-radius: 8px; border: 1px solid #e4e4e7; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        table th { text-align: left; padding: 10px 12px; font-weight: 600; border-bottom: 2px solid #e4e4e7; color: #71717a; font-size: 12px; text-transform: uppercase; letter-spacing: .05em; }
        table td { padding: 10px 12px; border-bottom: 1px solid #f4f4f5; vertical-align: middle; }
        table tr:last-child td { border-bottom: none; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 4px; font-size: 11px; font-weight: 500; }
        .badge-green { background: #dcfce7; color: #166534; }
        .badge-gray { background: #f4f4f5; color: #71717a; }
    </style>
</head>
<body>
<div class="cms-shell">
    <aside class="cms-sidebar">
        <div class="cms-sidebar-brand">
            <div class="mark">VT</div>
            <strong>Viviane CMS</strong>
            <small>Painel Administrativo</small>
        </div>
        <nav class="cms-sidebar-nav">
            <div class="nav-group">Conteúdo</div>
            <a href="{{ route('admin.brand.edit') }}" class="{{ request()->routeIs('admin.brand.*') ? 'active' : '' }}">
                <span class="dot"></span> Identidade
            </a>
            <a href="{{ route('admin.hero.edit') }}" class="{{ request()->routeIs('admin.hero.*') ? 'active' : '' }}">
                <span class="dot"></span> Hero
            </a>
            <a href="{{ route('admin.about.edit') }}" class="{{ request()->routeIs('admin.about.*') ? 'active' : '' }}">
                <span class="dot"></span> Sobre
            </a>
            <a href="{{ route('admin.projects.index') }}" class="{{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                <span class="dot"></span> Projetos
            </a>
            <a href="{{ route('admin.contact.edit') }}" class="{{ request()->routeIs('admin.contact.*') ? 'active' : '' }}">
                <span class="dot"></span> Contato
            </a>
            <a href="{{ route('admin.footer.edit') }}" class="{{ request()->routeIs('admin.footer.*') ? 'active' : '' }}">
                <span class="dot"></span> Rodapé
            </a>
            <div class="nav-group" style="margin-top:12px">Hero — detalhes</div>
            <a href="{{ route('admin.hero.tickers') }}" class="{{ request()->routeIs('admin.hero.tickers*') ? 'active' : '' }}">
                <span class="dot"></span> Ticker
            </a>
            <a href="{{ route('admin.hero.stats') }}" class="{{ request()->routeIs('admin.hero.stats*') ? 'active' : '' }}">
                <span class="dot"></span> Estatísticas
            </a>
        </nav>
        <div class="cms-sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="background:none;border:none;cursor:pointer;font-size:12px;color:#71717a;padding:0">
                    Sair da conta ({{ auth()->user()->name }})
                </button>
            </form>
        </div>
    </aside>

    <div class="cms-main">
        <div class="cms-header">
            <h1>@yield('title', 'Painel')</h1>
            <a href="{{ env('FRONTEND_URL', 'http://localhost:5173') }}" target="_blank"
               style="font-size:12px;color:#71717a;text-decoration:none;">
                Ver site →
            </a>
        </div>
        <div class="cms-content">
            @if(session('success'))
                <div class="alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert-error">
                    <ul style="margin:0;padding-left:16px">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
</body>
</html>
