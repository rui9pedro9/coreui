@extends('base::layouts.app')

@section('title', 'Lacatoni | Painel')
@section('page_title', 'Painel Lacatoni')
@section('page_subtitle', 'Resumo rapido da operacao textil')

@section('page_actions')
  <a class="btn btn-primary" href="{{ route('lacatoni.encomendas.create') }}">Nova encomenda</a>
  <a class="btn btn-secondary" href="{{ route('lacatoni.clientes.create') }}">Novo cliente</a>
@endsection

@section('content')
  <div class="grid grid-3">
    <div class="card">
      <h3>Encomendas abertas</h3>
      <strong>{{ $stats['encomendas_abertas'] }}</strong>
    </div>
    <div class="card">
      <h3>Producao em curso</h3>
      <strong>{{ $stats['producao_ativa'] }}</strong>
    </div>
    <div class="card">
      <h3>Entregas esta semana</h3>
      <strong>{{ $stats['entregas_semana'] }}</strong>
    </div>
  </div>

  <div class="card" style="margin-top: 22px;">
    <h3>Ultimas encomendas</h3>
    <table class="table" aria-label="Ultimas encomendas">
      <thead>
        <tr>
          <th>Codigo</th>
          <th>Cliente</th>
          <th>Estado</th>
          <th>Entrega prevista</th>
        </tr>
      </thead>
      <tbody>
        @forelse($encomendas as $encomenda)
          <tr>
            <td>{{ $encomenda->codigo }}</td>
            <td>{{ $encomenda->cliente->nome ?? 'Sem cliente' }}</td>
            <td><span class="badge">{{ $encomenda->estado }}</span></td>
            <td>{{ optional($encomenda->data_entrega_prevista)->format('d/m/Y') }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="4">Sem encomendas registadas.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
