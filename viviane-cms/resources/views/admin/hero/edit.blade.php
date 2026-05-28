@extends('layouts.admin')
@section('title', 'Hero — Conteúdo Principal')

@section('content')
<div class="card">
    <h2>Conteúdo do Hero</h2>
    <form method="POST" action="{{ route('admin.hero.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="form-group">
            <label>Eyebrow (linha de destaque topo)</label>
            <input name="eyebrow" value="{{ old('eyebrow', $hero->eyebrow) }}" maxlength="200" required>
        </div>
        <div class="form-group">
            <label>Role (função / cargo)</label>
            <input name="role" value="{{ old('role', $hero->role) }}" maxlength="150" required>
        </div>
        <div class="form-group">
            <label>Headline (texto longo de apresentação)</label>
            <textarea name="headline" required>{{ old('headline', $hero->headline) }}</textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>CTA Primário — label</label>
                <input name="cta_primary_label" value="{{ old('cta_primary_label', $hero->cta_primary_label) }}" maxlength="80" required>
            </div>
            <div class="form-group">
                <label>CTA Primário — href</label>
                <input name="cta_primary_href" value="{{ old('cta_primary_href', $hero->cta_primary_href) }}" maxlength="200" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>CTA Secundário — label</label>
                <input name="cta_secondary_label" value="{{ old('cta_secondary_label', $hero->cta_secondary_label) }}" maxlength="80" required>
            </div>
            <div class="form-group">
                <label>CTA Secundário — href</label>
                <input name="cta_secondary_href" value="{{ old('cta_secondary_href', $hero->cta_secondary_href) }}" maxlength="200" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Anos de atuação — valor (ex: 12+)</label>
                <input name="years_value" value="{{ old('years_value', $hero->years_value) }}" maxlength="20" required>
            </div>
            <div class="form-group">
                <label>Anos de atuação — label</label>
                <input name="years_label" value="{{ old('years_label', $hero->years_label) }}" maxlength="80" required>
            </div>
        </div>

        <div class="form-group">
            <label>Alt da foto de perfil</label>
            <input name="portrait_alt" value="{{ old('portrait_alt', $hero->portrait_alt) }}" maxlength="150" required>
        </div>
        <div class="form-group">
            <label>Foto de perfil (deixe vazio para manter atual)</label>
            @if($hero->portrait_src)
                <div style="margin-bottom:8px">
                    <img src="{{ $hero->portrait_src }}" class="img-preview" onerror="this.style.display='none'">
                    <div style="font-size:11px;color:#71717a;margin-top:4px">{{ $hero->portrait_src }}</div>
                </div>
            @endif
            <input type="file" name="portrait" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary">Salvar Hero</button>
        <a href="{{ route('admin.hero.tickers') }}" class="btn btn-secondary" style="margin-left:8px">Editar Ticker →</a>
        <a href="{{ route('admin.hero.stats') }}" class="btn btn-secondary" style="margin-left:8px">Editar Stats →</a>
    </form>
</div>
@endsection
