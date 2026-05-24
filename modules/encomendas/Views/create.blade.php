@extends('base::layouts.app')

@section('title', 'Lacatoni | Nova Encomenda')
@section('page_title', 'Nova encomenda')
@section('page_subtitle', 'Registo rapido de pedido textil')

@section('page_actions')
  <a class="btn btn-secondary" href="{{ route('lacatoni.encomendas.index') }}">Voltar</a>
@endsection

@section('content')
  <div class="card">
    <form method="POST" action="{{ route('lacatoni.encomendas.store') }}">
      @csrf
      <div class="form-grid">
        <div>
          <label for="codigo">Codigo</label>
          <input id="codigo" name="codigo" type="text" value="{{ old('codigo') }}" required>
        </div>
        <div>
          <label for="cliente_id">Cliente</label>
          <select id="cliente_id" name="cliente_id" required>
            <option value="">Selecionar cliente</option>
            @foreach($clientes as $cliente)
              <option value="{{ $cliente->id }}" @selected(old('cliente_id') == $cliente->id)>
                {{ $cliente->nome }}
              </option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="data_encomenda">Data encomenda</label>
          <input id="data_encomenda" name="data_encomenda" type="date" value="{{ old('data_encomenda') }}" required>
        </div>
        <div>
          <label for="data_entrega_prevista">Entrega prevista</label>
          <input id="data_entrega_prevista" name="data_entrega_prevista" type="date" value="{{ old('data_entrega_prevista') }}">
        </div>
        <div>
          <label for="estado">Estado</label>
          <select id="estado" name="estado">
            <option value="Recebida" @selected(old('estado') === 'Recebida')>Recebida</option>
            <option value="Em producao" @selected(old('estado') === 'Em producao')>Em producao</option>
            <option value="Controlo de qualidade" @selected(old('estado') === 'Controlo de qualidade')>Controlo de qualidade</option>
            <option value="Em expedicao" @selected(old('estado') === 'Em expedicao')>Em expedicao</option>
          </select>
        </div>
      </div>

      <div style="margin-top: 20px;">
        <label for="observacoes">Observacoes</label>
        <textarea id="observacoes" name="observacoes">{{ old('observacoes') }}</textarea>
      </div>

      <div class="card" style="margin-top: 20px; background: var(--surface-2);">
        <h3>Item principal</h3>
        <div class="form-grid">
          <div>
            <label for="produto_id">Produto / tecido</label>
            <select id="produto_id" name="produto_id">
              <option value="">Selecionar produto</option>
              @foreach($produtos as $produto)
                <option value="{{ $produto->id }}" @selected(old('produto_id') == $produto->id)>
                  {{ $produto->nome }}
                </option>
              @endforeach
            </select>
          </div>
          <div>
            <label for="quantidade">Quantidade</label>
            <input id="quantidade" name="quantidade" type="number" step="0.01" value="{{ old('quantidade') }}">
          </div>
          <div>
            <label for="preco_unitario">Preco unitario</label>
            <input id="preco_unitario" name="preco_unitario" type="number" step="0.01" value="{{ old('preco_unitario') }}">
          </div>
        </div>
      </div>

      <div style="margin-top: 20px;">
        <button class="btn btn-primary" type="submit">Guardar encomenda</button>
      </div>
    </form>
  </div>
@endsection
