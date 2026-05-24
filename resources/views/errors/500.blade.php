@extends('layouts.auth')

@section('title', 'Lacatoni | 500')

@section('content')
  <div class="wrap">
    <section class="hero">
      <div>
        <div class="brand">Lacatoni</div>
        <p>Ocorreu um erro interno no sistema.</p>
      </div>
      <small>Erro 500</small>
    </section>
    <section class="card">
      <h1>Erro interno</h1>
      <p>Tenta novamente ou contacta o administrador.</p>
      <a class="btn" href="{{ url('/') }}">Voltar ao painel</a>
    </section>
  </div>
@endsection
