@extends('layouts.admin')
@section('title', 'Novo Projeto')

@section('content')
<div class="card">
    <h2>Novo Projeto</h2>
    <form method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-row">
            <div class="form-group">
                <label>Título</label>
                <input name="title" value="{{ old('title') }}" maxlength="150" required>
            </div>
            <div class="form-group">
                <label>Tag (categoria)</label>
                <input name="tag" value="{{ old('tag') }}" maxlength="80" required placeholder="Ex: Comunidade">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Ano</label>
                <input name="year" value="{{ old('year', date('Y')) }}" maxlength="10" required>
            </div>
            <div class="form-group">
                <label>Tamanho do card</label>
                <select name="size" required>
                    @foreach(['big', 'med', 'tall', 'wide', 'sm'] as $sz)
                        <option value="{{ $sz }}" {{ old('size', 'med') === $sz ? 'selected' : '' }}>{{ $sz }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-group">
            <label>Descrição</label>
            <textarea name="description" required style="min-height:100px">{{ old('description') }}</textarea>
        </div>
        <div class="form-group">
            <label>Imagem do projeto *</label>
            <input type="file" name="image" accept="image/*" required>
        </div>
        <div class="form-group">
            <label>Alt da imagem</label>
            <input name="alt" value="{{ old('alt') }}" maxlength="150" required>
        </div>
        <div class="form-group">
            <label><input type="checkbox" name="active" value="1" checked> Projeto ativo (visível no site)</label>
        </div>

        <button type="submit" class="btn btn-primary">Criar Projeto</button>
        <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary" style="margin-left:8px">Cancelar</a>
    </form>
</div>
@endsection
