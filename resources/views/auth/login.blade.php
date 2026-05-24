@extends('layouts.auth')

@section('title', 'Lacatoni | Login')

@section('content')
  <div class="wrap">
    <section class="hero">
      <div>
        <div class="brand">Lacatoni</div>
        <p>Gestao textil integrada com foco em encomendas, producao e entregas.</p>
      </div>
      <small>Acesso reservado a colaboradores</small>
    </section>

    <section class="card">
      <h1>Entrar</h1>
      <p>Usa as tuas credenciais para aceder ao painel.</p>
      <form method="POST" action="{{ route('login') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>

        <button class="btn" type="submit">Entrar</button>
      </form>

      @if (Route::has('password.request'))
        <div class="helper">
          <a href="{{ route('password.request') }}">Esqueceu a password?</a>
        </div>
      @endif
    </section>
  </div>
@endsection
