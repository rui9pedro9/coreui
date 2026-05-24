@extends('base::layouts.app')

@section('title', 'Lacatoni | Editar Fatura')
@section('page_title', 'Editar fatura')
@section('page_subtitle', 'Atualizar dados financeiros')

@section('page_actions')
  <a class="btn btn-secondary" href="{{ route('lacatoni.faturas.index') }}">Voltar</a>
@endsection

@section('content')
  <div class="card">
    <form method="POST" action="{{ route('lacatoni.faturas.update', $fatura) }}">
      @csrf
      @method('PUT')
      <div class="form-grid">
        <div>
          <label for="numero">Numero</label>
          <input id="numero" name="numero" type="text" value="{{ old('numero', $fatura->numero) }}" required>
        </div>
        <div>
          <label for="encomenda_id">Encomenda</label>
          <select id="encomenda_id" name="encomenda_id">
            <option value="">Selecionar encomenda</option>
            @foreach($encomendas as $encomenda)
              <option value="{{ $encomenda->id }}" @selected(old('encomenda_id', $fatura->encomenda_id) == $encomenda->id)>
                {{ $encomenda->codigo }}
              </option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="data_emissao">Data emissao</label>
          <input id="data_emissao" name="data_emissao" type="date" value="{{ old('data_emissao', optional($fatura->data_emissao)->format('Y-m-d')) }}">
        </div>
        <div>
          <label for="data_vencimento">Data vencimento</label>
          <input id="data_vencimento" name="data_vencimento" type="date" value="{{ old('data_vencimento', optional($fatura->data_vencimento)->format('Y-m-d')) }}">
        </div>
        <div>
          <label for="total">Total</label>
          <input id="total" name="total" type="number" step="0.01" value="{{ old('total', $fatura->total) }}">
        </div>
        <div>
          <label for="estado">Estado</label>
          <select id="estado" name="estado">
            @foreach(['Pendente','Pago','Vencido'] as $estado)
              <option value="{{ $estado }}" @selected(old('estado', $fatura->estado) === $estado)>{{ $estado }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div style="margin-top: 20px;">
        <button class="btn btn-primary" type="submit">Guardar alteracoes</button>
      </div>
    </form>
  </div>
@endsection
