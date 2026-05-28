@extends('layouts.admin')
@section('title', 'Seção Contato')

@section('content')
<div class="card">
    <h2>Contato</h2>
    <form method="POST" action="{{ route('admin.contact.update') }}">
        @csrf @method('PUT')

        <div class="form-group">
            <label>Label da seção</label>
            <input name="section_label" value="{{ old('section_label', $contact->section_label) }}" maxlength="100" required>
        </div>
        <div class="form-row-3">
            <div class="form-group">
                <label>Título — antes</label>
                <input name="title_before" value="{{ old('title_before', $contact->title_before) }}" maxlength="100" required>
            </div>
            <div class="form-group">
                <label>Título — ênfase</label>
                <input name="title_em" value="{{ old('title_em', $contact->title_em) }}" maxlength="100" required>
            </div>
            <div class="form-group">
                <label>Título — depois</label>
                <input name="title_after" value="{{ old('title_after', $contact->title_after) }}" maxlength="150" required>
            </div>
        </div>

        <div class="form-group">
            <label>URL do Grupo WhatsApp</label>
            <input name="wa_group_url" value="{{ old('wa_group_url', $contact->wa_group_url) }}" maxlength="500" required type="url">
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Eyebrow do WhatsApp</label>
                <input name="wa_eyebrow" value="{{ old('wa_eyebrow', $contact->wa_eyebrow) }}" maxlength="150" required>
            </div>
            <div class="form-group">
                <label>Título do card WhatsApp</label>
                <input name="wa_title" value="{{ old('wa_title', $contact->wa_title) }}" maxlength="200" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Texto do botão (CTA)</label>
                <input name="wa_cta" value="{{ old('wa_cta', $contact->wa_cta) }}" maxlength="80" required>
            </div>
            <div class="form-group">
                <label>Texto auxiliar abaixo do botão</label>
                <input name="wa_helper" value="{{ old('wa_helper', $contact->wa_helper) }}" maxlength="200" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Salvar Contato</button>
    </form>
</div>
@endsection
