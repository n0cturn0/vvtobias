@extends('layouts.admin')
@section('title', 'Projetos')

@section('content')
<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
        <h2 style="margin:0">Projetos</h2>
        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">+ Novo Projeto</a>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:60px">Imagem</th>
                <th>Título</th>
                <th>Tag</th>
                <th>Ano</th>
                <th>Tamanho</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($projects as $project)
            <tr>
                <td>
                    <img src="{{ $project->src }}" style="width:48px;height:36px;object-fit:cover;border-radius:4px" onerror="this.style.display='none'">
                </td>
                <td><strong>{{ $project->title }}</strong></td>
                <td>{{ $project->tag }}</td>
                <td>{{ $project->year }}</td>
                <td><span class="badge badge-gray">{{ $project->size }}</span></td>
                <td>
                    @if($project->active)
                        <span class="badge badge-green">Ativo</span>
                    @else
                        <span class="badge badge-gray">Oculto</span>
                    @endif
                </td>
                <td style="display:flex;gap:8px">
                    <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-sm btn-secondary">Editar</a>
                    <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('Remover projeto?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Remover</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="card">
    <h2>Cabeçalho da seção</h2>
    <form method="POST" action="{{ route('admin.projects.header') }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Label (ex: — 02 / Projetos realizados)</label>
            <input name="section_label" value="{{ old('section_label', $header->section_label) }}" maxlength="100" required>
        </div>
        <div class="form-row-3">
            <div class="form-group">
                <label>Título — antes</label>
                <input name="title_before" value="{{ old('title_before', $header->title_before) }}" maxlength="100" required>
            </div>
            <div class="form-group">
                <label>Título — ênfase</label>
                <input name="title_em" value="{{ old('title_em', $header->title_em) }}" maxlength="100" required>
            </div>
            <div class="form-group">
                <label>Título — depois</label>
                <input name="title_after" value="{{ old('title_after', $header->title_after) }}" maxlength="150" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Salvar cabeçalho</button>
    </form>
</div>
@endsection
