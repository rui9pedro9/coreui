@extends('base::layouts.app')

@section('title', 'Lacatoni | Faturas')
@section('page_title', 'Faturas')
@section('page_subtitle', 'Financeiro e cobrancas')

@section('page_actions')
  <a class="btn btn-primary" href="{{ route('lacatoni.faturas.create') }}">Nova fatura</a>
@endsection

@section('content')
  <div class="card" style="margin-bottom: 18px;">
    <form method="GET" action="{{ route('lacatoni.faturas.index') }}">
      <div class="form-grid">
        <div>
          <label for="numero">Numero</label>
          <input id="numero" name="numero" type="text" value="{{ request('numero') }}">
        </div>
        <div>
          <label for="estado">Estado</label>
          <select id="estado" name="estado">
            <option value="">Todos</option>
            @foreach(['Pendente','Pago','Vencido'] as $estado)
              <option value="{{ $estado }}" @selected(request('estado') === $estado)>{{ $estado }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="encomenda_id">Encomenda</label>
          <select id="encomenda_id" name="encomenda_id">
            <option value="">Todas</option>
            @foreach($encomendas as $encomenda)
              <option value="{{ $encomenda->id }}" @selected(request('encomenda_id') == $encomenda->id)>{{ $encomenda->codigo }}</option>
            @endforeach
          </select>
        </div>
        <div style="align-self: end;">
          <button class="btn btn-secondary" type="submit">Filtrar</button>
        </div>
      </div>
    </form>
  </div>

  <div class="card">
    <table class="table" aria-label="Lista de faturas">
      <thead>
        <tr>
          <th>Numero</th>
          <th>Encomenda</th>
          <th>Data emissao</th>
          <th>Total</th>
          <th>Estado</th>
          <th>Acao</th>
        </tr>
      </thead>
      <tbody>
        @forelse($faturas as $fatura)
          <tr>
            <td>{{ $fatura->numero }}</td>
            <td>{{ $fatura->encomenda->codigo ?? '-' }}</td>
            <td>{{ optional($fatura->data_emissao)->format('d/m/Y') }}</td>
            <td>{{ number_format($fatura->total ?? 0, 2, ',', '.') }} €</td>
            <td><span class="badge">{{ $fatura->estado }}</span></td>
            <td>
              <a class="btn btn-secondary" href="{{ route('lacatoni.faturas.edit', $fatura) }}">Editar</a>
              <form method="POST" action="{{ route('lacatoni.faturas.destroy', $fatura) }}" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-secondary" type="submit">Apagar</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6">Sem faturas registadas.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
