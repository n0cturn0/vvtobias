@extends('layouts.admin')
@section('title', 'Seção Sobre')

@section('content')
<div class="card">
    <h2>Sobre Mim</h2>
    <form method="POST" action="{{ route('admin.about.update') }}" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="form-row">
            <div class="form-group">
                <label>Label da seção (ex: — 01 / Sobre mim)</label>
                <input name="section_label" value="{{ old('section_label', $about->section_label) }}" maxlength="100" required>
            </div>
        </div>

        <div class="form-row-3">
            <div class="form-group">
                <label>Título — antes</label>
                <input name="title_before" value="{{ old('title_before', $about->title_before) }}" maxlength="100" required>
            </div>
            <div class="form-group">
                <label>Título — ênfase (itálico)</label>
                <input name="title_em" value="{{ old('title_em', $about->title_em) }}" maxlength="100" required>
            </div>
            <div class="form-group">
                <label>Título — depois</label>
                <input name="title_after" value="{{ old('title_after', $about->title_after) }}" maxlength="150" required>
            </div>
        </div>

        <div class="form-group">
            <label>Lede (frase de abertura)</label>
            <textarea name="lede" required>{{ old('lede', $about->lede) }}</textarea>
        </div>
        <div class="form-group">
            <label>Parágrafo 1</label>
            <textarea name="paragraph_1" required style="min-height:100px">{{ old('paragraph_1', $about->paragraph_1) }}</textarea>
        </div>
        <div class="form-group">
            <label>Parágrafo 2 (opcional)</label>
            <textarea name="paragraph_2" style="min-height:100px">{{ old('paragraph_2', $about->paragraph_2) }}</textarea>
        </div>
        <div class="form-group">
            <label>Assinatura</label>
            <input name="signature" value="{{ old('signature', $about->signature) }}" maxlength="100" required>
        </div>

        <div class="form-group">
            <label>Citação (texto entre aspas)</label>
            <textarea name="quote_text" required>{{ old('quote_text', $about->quote_text) }}</textarea>
        </div>
        <div class="form-group">
            <label>Fonte da citação</label>
            <input name="quote_source" value="{{ old('quote_source', $about->quote_source) }}" maxlength="150" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Alt da imagem lateral</label>
                <input name="visual_alt" value="{{ old('visual_alt', $about->visual_alt) }}" maxlength="150" required>
            </div>
        </div>

        <div class="form-group">
            <label>Imagem lateral (deixe vazio para manter atual)</label>
            @if($about->visual_src)
                <div style="margin-bottom:8px">
                    <img src="{{ $about->visual_src }}" class="img-preview" onerror="this.style.display='none'">
                    <div style="font-size:11px;color:#71717a;margin-top:4px">{{ $about->visual_src }}</div>
                </div>
            @endif
            <input type="file" name="visual" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary">Salvar Sobre</button>
    </form>
</div>
@endsection
