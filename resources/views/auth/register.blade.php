@extends('layouts.auth')

@section('title', 'Lacatoni | Registo')

@section('content')
  <div class="wrap">
    <section class="hero">
      <div>
        <div class="brand">Lacatoni</div>
        <p>Cria o teu acesso para gerir encomendas e producao.</p>
      </div>
      <small>Registo interno</small>
    </section>

    <section class="card">
      <h1>Registo</h1>
      <p>Preenche os dados para criar a conta.</p>
      <form method="POST" action="{{ route('register') }}">
        @csrf
        <label for="name">Nome</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus>

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required>

        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>

        <label for="password-confirm">Confirmar password</label>
        <input id="password-confirm" name="password_confirmation" type="password" required>

        <button class="btn" type="submit">Criar conta</button>
      </form>
    </section>
  </div>
@endsection
