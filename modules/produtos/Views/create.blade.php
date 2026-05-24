@extends('base::layouts.app')

@section('title', 'Lacatoni | Novo Produto')
@section('page_title', 'Novo produto')
@section('page_subtitle', 'Novo artigo ou tecido em stock')

@section('page_actions')
  <a class="btn btn-secondary" href="{{ route('lacatoni.produtos.index') }}">Voltar</a>
@endsection

@section('content')
  <div class="card">
    <form method="POST" action="{{ route('lacatoni.produtos.store') }}">
      @csrf
      <div class="form-grid">
        <div>
          <label for="nome">Nome</label>
          <input id="nome" name="nome" type="text" value="{{ old('nome') }}" required>
        </div>
        <div>
          <label for="sku">SKU</label>
          <input id="sku" name="sku" type="text" value="{{ old('sku') }}">
        </div>
        <div>
          <label for="categoria">Categoria</label>
          <input id="categoria" name="categoria" type="text" value="{{ old('categoria') }}">
        </div>
        <div>
          <label for="cor">Cor</label>
          <input id="cor" name="cor" type="text" value="{{ old('cor') }}">
        </div>
        <div>
          <label for="largura_cm">Largura (cm)</label>
          <input id="largura_cm" name="largura_cm" type="number" value="{{ old('largura_cm') }}">
        </div>
        <div>
          <label for="gramagem_gsm">Gramagem (gsm)</label>
          <input id="gramagem_gsm" name="gramagem_gsm" type="number" value="{{ old('gramagem_gsm') }}">
        </div>
        <div>
          <label for="preco_unitario">Preco unitario</label>
          <input id="preco_unitario" name="preco_unitario" type="number" step="0.01" value="{{ old('preco_unitario') }}">
        </div>
      </div>
      <div style="margin-top: 20px;">
        <button class="btn btn-primary" type="submit">Guardar produto</button>
      </div>
    </form>
  </div>
@endsection
