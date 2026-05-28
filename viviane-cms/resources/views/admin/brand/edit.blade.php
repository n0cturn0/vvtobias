@extends('layouts.admin')
@section('title', 'Identidade do Site')

@section('content')
<div class="card">
    <h2>Identidade</h2>
    <form method="POST" action="{{ route('admin.brand.update') }}">
        @csrf @method('PUT')
        <div class="form-row">
            <div class="form-group">
                <label>Iniciais (ex: VT)</label>
                <input name="initials" value="{{ old('initials', $brand->initials) }}" maxlength="10" required>
            </div>
            <div class="form-group">
                <label>Nome completo</label>
                <input name="name" value="{{ old('name', $brand->name) }}" maxlength="100" required>
            </div>
        </div>
        <div class="form-group">
            <label>Tagline (abaixo do logo)</label>
            <input name="tagline" value="{{ old('tagline', $brand->tagline) }}" maxlength="150" required>
        </div>
        <button type="submit" class="btn btn-primary">Salvar</button>
    </form>
</div>
@endsection
