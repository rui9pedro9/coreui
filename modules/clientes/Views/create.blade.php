@extends('base::layouts.app')

@section('title', 'Lacatoni | Novo Cliente')
@section('page_title', 'Novo cliente')
@section('page_subtitle', 'Registo comercial completo')

@section('page_actions')
  <a class="btn btn-secondary" href="{{ route('lacatoni.clientes.index') }}">Voltar</a>
@endsection

@section('content')
  <div class="card">
    <form method="POST" action="{{ route('lacatoni.clientes.store') }}">
      @csrf
      <div class="form-grid">
        <div>
          <label for="nome">Nome</label>
          <input id="nome" name="nome" type="text" value="{{ old('nome') }}" required>
        </div>
        <div>
          <label for="nif">NIF</label>
          <input id="nif" name="nif" type="text" value="{{ old('nif') }}">
        </div>
        <div>
          <label for="email">Email</label>
          <input id="email" name="email" type="email" value="{{ old('email') }}">
        </div>
        <div>
          <label for="telefone">Telefone</label>
          <input id="telefone" name="telefone" type="text" value="{{ old('telefone') }}">
        </div>
        <div>
          <label for="morada">Morada</label>
          <input id="morada" name="morada" type="text" value="{{ old('morada') }}">
        </div>
        <div>
          <label for="cidade">Cidade</label>
          <input id="cidade" name="cidade" type="text" value="{{ old('cidade') }}">
        </div>
        <div>
          <label for="pais">Pais</label>
          <input id="pais" name="pais" type="text" value="{{ old('pais') }}">
        </div>
      </div>
      <div style="margin-top: 20px;">
        <button class="btn btn-primary" type="submit">Guardar cliente</button>
      </div>
    </form>
  </div>
@endsection
