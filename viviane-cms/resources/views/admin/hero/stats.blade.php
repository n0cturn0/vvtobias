@extends('layouts.admin')
@section('title', 'Hero — Estatísticas')

@section('content')
<div class="card">
    <h2>Cards de Estatísticas</h2>
    @foreach($stats as $stat)
    <form method="POST" action="{{ route('admin.hero.stats.update', $stat) }}" style="margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid #f4f4f5">
        @csrf @method('PUT')
        <div class="form-row-3">
            <div class="form-group">
                <label>Valor (ex: 120, 8k)</label>
                <input name="value" value="{{ $stat->value }}" maxlength="20" required>
            </div>
            <div class="form-group">
                <label>Acento (ex: +, %)</label>
                <input name="accent" value="{{ $stat->accent }}" maxlength="5" placeholder="+ ou % ou vazio">
            </div>
            <div class="form-group" style="grid-column:span 1">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary" style="width:100%">Salvar</button>
            </div>
        </div>
        <div class="form-group">
            <label>Label (descrição do número)</label>
            <input name="label" value="{{ $stat->label }}" maxlength="150" required>
        </div>
    </form>
    @endforeach
</div>
@endsection
