@extends('base::layouts.app')

@section('title', 'Lacatoni | Editar Encomenda')
@section('page_title', 'Editar encomenda')
@section('page_subtitle', 'Atualizar dados do pedido')

@section('page_actions')
  <a class="btn btn-secondary" href="{{ route('lacatoni.encomendas.index') }}">Voltar</a>
@endsection

@section('content')
  <div class="card">
    <form method="POST" action="{{ route('lacatoni.encomendas.update', $encomenda) }}">
      @csrf
      @method('PUT')
      <div class="form-grid">
        <div>
          <label for="codigo">Codigo</label>
          <input id="codigo" name="codigo" type="text" value="{{ old('codigo', $encomenda->codigo) }}" required>
        </div>
        <div>
          <label for="cliente_id">Cliente</label>
          <select id="cliente_id" name="cliente_id" required>
            @foreach($clientes as $cliente)
              <option value="{{ $cliente->id }}" @selected(old('cliente_id', $encomenda->cliente_id) == $cliente->id)>
                {{ $cliente->nome }}
              </option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="data_encomenda">Data encomenda</label>
          <input id="data_encomenda" name="data_encomenda" type="date" value="{{ old('data_encomenda', optional($encomenda->data_encomenda)->format('Y-m-d')) }}" required>
        </div>
        <div>
          <label for="data_entrega_prevista">Entrega prevista</label>
          <input id="data_entrega_prevista" name="data_entrega_prevista" type="date" value="{{ old('data_entrega_prevista', optional($encomenda->data_entrega_prevista)->format('Y-m-d')) }}">
        </div>
        <div>
          <label for="estado">Estado</label>
          <select id="estado" name="estado">
            @foreach(['Recebida','Em producao','Controlo de qualidade','Em expedicao','Entregue'] as $estado)
              <option value="{{ $estado }}" @selected(old('estado', $encomenda->estado) === $estado)>{{ $estado }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div style="margin-top: 20px;">
        <label for="observacoes">Observacoes</label>
        <textarea id="observacoes" name="observacoes">{{ old('observacoes', $encomenda->observacoes) }}</textarea>
      </div>

      @php
        $item = $encomenda->itens->first();
      @endphp
      <div class="card" style="margin-top: 20px; background: var(--surface-2);">
        <h3>Item principal</h3>
        <div class="form-grid">
          <div>
            <label for="produto_id">Produto / tecido</label>
            <select id="produto_id" name="produto_id">
              <option value="">Selecionar produto</option>
              @foreach($produtos as $produto)
                <option value="{{ $produto->id }}" @selected(old('produto_id', optional($item)->produto_id) == $produto->id)>
                  {{ $produto->nome }}
                </option>
              @endforeach
            </select>
          </div>
          <div>
            <label for="quantidade">Quantidade</label>
            <input id="quantidade" name="quantidade" type="number" step="0.01" value="{{ old('quantidade', optional($item)->quantidade) }}">
          </div>
          <div>
            <label for="preco_unitario">Preco unitario</label>
            <input id="preco_unitario" name="preco_unitario" type="number" step="0.01" value="{{ old('preco_unitario', optional($item)->preco_unitario) }}">
          </div>
        </div>
      </div>

      <div style="margin-top: 20px;">
        <button class="btn btn-primary" type="submit">Guardar alteracoes</button>
      </div>
    </form>
  </div>
@endsection
