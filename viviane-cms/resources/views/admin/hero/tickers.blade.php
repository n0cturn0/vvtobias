@extends('layouts.admin')
@section('title', 'Hero — Ticker')

@section('content')
<div class="card">
    <h2>Itens do Ticker</h2>
    <table>
        <thead>
            <tr>
                <th>Ordem</th>
                <th>Texto</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickers as $ticker)
            <tr>
                <td style="color:#71717a;width:60px">{{ $ticker->sort_order + 1 }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.hero.tickers.update', $ticker) }}" style="display:flex;gap:8px;align-items:center">
                        @csrf @method('PUT')
                        <input name="text" value="{{ $ticker->text }}" style="flex:1;padding:6px 10px;border:1px solid #d4d4d8;border-radius:6px;font-size:13px">
                        <button type="submit" class="btn btn-sm btn-primary">Salvar</button>
                    </form>
                </td>
                <td>
                    <form method="POST" action="{{ route('admin.hero.tickers.destroy', $ticker) }}" onsubmit="return confirm('Remover este item?')">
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
    <h2>Adicionar novo item</h2>
    <form method="POST" action="{{ route('admin.hero.tickers.store') }}" style="display:flex;gap:12px;align-items:flex-end">
        @csrf
        <div class="form-group" style="flex:1;margin:0">
            <label>Texto do item</label>
            <input name="text" maxlength="150" required placeholder="Ex: Novo Destaque">
        </div>
        <button type="submit" class="btn btn-primary">Adicionar</button>
    </form>
</div>
@endsection
