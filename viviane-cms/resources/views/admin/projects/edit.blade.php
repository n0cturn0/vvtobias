@extends('layouts.admin')
@section('title', 'Editar Projeto')

@section('content')
<div class="card">
    <h2>Editar: {{ $project->title }}</h2>
    <form method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="form-row">
            <div class="form-group">
                <label>Título</label>
                <input name="title" value="{{ old('title', $project->title) }}" maxlength="150" required>
            </div>
            <div class="form-group">
                <label>Tag (categoria)</label>
                <input name="tag" value="{{ old('tag', $project->tag) }}" maxlength="80" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Ano</label>
                <input name="year" value="{{ old('year', $project->year) }}" maxlength="10" required>
            </div>
            <div class="form-group">
                <label>Tamanho do card</label>
                <select name="size" required>
                    @foreach(['big', 'med', 'tall', 'wide', 'sm'] as $sz)
                        <option value="{{ $sz }}" {{ old('size', $project->size) === $sz ? 'selected' : '' }}>{{ $sz }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-group">
            <label>Descrição</label>
            <textarea name="description" required style="min-height:100px">{{ old('description', $project->description) }}</textarea>
        </div>

        <div class="form-group">
            <label>Imagem atual</label>
            <div style="margin-bottom:8px">
                <img src="{{ $project->src }}" class="img-preview" onerror="this.style.display='none'">
                <div style="font-size:11px;color:#71717a;margin-top:4px">{{ $project->src }}</div>
            </div>
            <label>Nova imagem (deixe vazio para manter atual)</label>
            <input type="file" name="image" accept="image/*">
        </div>
        <div class="form-group">
            <label>Alt da imagem</label>
            <input name="alt" value="{{ old('alt', $project->alt) }}" maxlength="150" required>
        </div>
        <div class="form-group">
            <label><input type="checkbox" name="active" value="1" {{ $project->active ? 'checked' : '' }}> Projeto ativo (visível no site)</label>
        </div>

        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
        <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary" style="margin-left:8px">Cancelar</a>
    </form>
</div>
@endsection
