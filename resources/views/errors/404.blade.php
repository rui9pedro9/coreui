@extends('layouts.auth')

@section('title', 'Lacatoni | 404')

@section('content')
  <div class="wrap">
    <section class="hero">
      <div>
        <div class="brand">Lacatoni</div>
        <p>Algo nao foi encontrado nesta rota.</p>
      </div>
      <small>Erro 404</small>
    </section>
    <section class="card">
      <h1>Pagina nao encontrada</h1>
      <p>Verifica o endereco ou volta ao painel.</p>
      <a class="btn" href="{{ url('/') }}">Voltar ao painel</a>
    </section>
  </div>
@endsection
