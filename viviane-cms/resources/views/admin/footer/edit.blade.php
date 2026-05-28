@extends('layouts.admin')
@section('title', 'Rodapé')

@section('content')
<div class="card">
    <h2>Textos do Rodapé</h2>
    <form method="POST" action="{{ route('admin.footer.update') }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Descrição</label>
            <textarea name="description" required>{{ old('description', $footer->description) }}</textarea>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Copyright</label>
                <input name="copyright" value="{{ old('copyright', $footer->copyright) }}" maxlength="200" required>
            </div>
            <div class="form-group">
                <label>Localização</label>
                <input name="location" value="{{ old('location', $footer->location) }}" maxlength="150" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Salvar Rodapé</button>
    </form>
</div>

<div class="card">
    <h2>Links Sociais</h2>
    <table>
        <thead>
            <tr><th>Plataforma</th><th>URL</th><th>WhatsApp?</th><th>Ações</th></tr>
        </thead>
        <tbody>
            @foreach($socials as $social)
            <tr>
                <td>{{ $social->label }}</td>
                <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $social->href }}</td>
                <td>
                    @if($social->is_whatsapp)
                        <span class="badge badge-green">Sim</span>
                    @else
                        <span class="badge badge-gray">Não</span>
                    @endif
                </td>
                <td style="display:flex;gap:8px">
                    <button onclick="toggleEdit({{ $social->id }})" class="btn btn-sm btn-secondary">Editar</button>
                    <form method="POST" action="{{ route('admin.footer.social.destroy', $social) }}" onsubmit="return confirm('Remover?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Remover</button>
                    </form>
                </td>
            </tr>
            <tr id="edit-{{ $social->id }}" style="display:none">
                <td colspan="4" style="padding:12px;background:#f9f9f9">
                    <form method="POST" action="{{ route('admin.footer.social.update', $social) }}" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap">
                        @csrf @method('PUT')
                        <div class="form-group" style="margin:0;min-width:140px">
                            <label>Plataforma</label>
                            <input name="label" value="{{ $social->label }}" required>
                        </div>
                        <div class="form-group" style="margin:0;flex:1;min-width:200px">
                            <label>URL</label>
                            <input name="href" value="{{ $social->href }}" required>
                        </div>
                        <div class="form-group" style="margin:0">
                            <label><input type="checkbox" name="is_whatsapp" value="1" {{ $social->is_whatsapp ? 'checked' : '' }}> É WhatsApp</label>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Salvar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="card">
    <h2>Adicionar link social</h2>
    <form method="POST" action="{{ route('admin.footer.social.store') }}" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap">
        @csrf
        <div class="form-group" style="margin:0;min-width:140px">
            <label>Plataforma</label>
            <input name="label" required placeholder="Instagram">
        </div>
        <div class="form-group" style="margin:0;flex:1;min-width:200px">
            <label>URL</label>
            <input name="href" required placeholder="https://instagram.com/...">
        </div>
        <div class="form-group" style="margin:0">
            <label><input type="checkbox" name="is_whatsapp" value="1"> É WhatsApp</label>
        </div>
        <button type="submit" class="btn btn-primary">Adicionar</button>
    </form>
</div>

<script>
function toggleEdit(id) {
    const row = document.getElementById('edit-' + id);
    row.style.display = row.style.display === 'none' ? 'table-row' : 'none';
}
</script>
@endsection
