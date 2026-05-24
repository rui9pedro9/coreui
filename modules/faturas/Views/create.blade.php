@extends('base::layouts.app')

@section('title', 'Lacatoni | Nova Fatura')
@section('page_title', 'Nova fatura')
@section('page_subtitle', 'Lancamento financeiro')

@section('page_actions')
  <a class="btn btn-secondary" href="{{ route('lacatoni.faturas.index') }}">Voltar</a>
@endsection

@section('content')
  <div class="card">
    <form method="POST" action="{{ route('lacatoni.faturas.store') }}">
      @csrf
      <div class="form-grid">
        <div>
          <label for="numero">Numero</label>
          <input id="numero" name="numero" type="text" value="{{ old('numero') }}" required>
        </div>
        <div>
          <label for="encomenda_id">Encomenda</label>
          <select id="encomenda_id" name="encomenda_id">
            <option value="">Selecionar encomenda</option>
            @foreach($encomendas as $encomenda)
              <option value="{{ $encomenda->id }}" @selected(old('encomenda_id') == $encomenda->id)>
                {{ $encomenda->codigo }}
              </option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="data_emissao">Data emissao</label>
          <input id="data_emissao" name="data_emissao" type="date" value="{{ old('data_emissao') }}">
        </div>
        <div>
          <label for="data_vencimento">Data vencimento</label>
          <input id="data_vencimento" name="data_vencimento" type="date" value="{{ old('data_vencimento') }}">
        </div>
        <div>
          <label for="total">Total</label>
          <input id="total" name="total" type="number" step="0.01" value="{{ old('total') }}">
        </div>
        <div>
          <label for="estado">Estado</label>
          <select id="estado" name="estado">
            <option value="Pendente">Pendente</option>
            <option value="Pago">Pago</option>
            <option value="Vencido">Vencido</option>
          </select>
        </div>
      </div>
      <div style="margin-top: 20px;">
        <button class="btn btn-primary" type="submit">Guardar fatura</button>
      </div>
    </form>
  </div>
@endsection
