@php
  $route = Route::currentRouteName();
@endphp

<aside class="sidebar">
  <div class="brand">
    <img src="{{ asset('assets/img/Imagem colada.png') }}" alt="Lacatoni" style="max-width: 160px; filter: brightness(0) invert(1);">
  </div>

  <nav class="nav">
    @can('menu.painel')
      <a class="{{ $route === 'lacatoni.dashboard' ? 'active' : '' }}" href="{{ route('lacatoni.dashboard') }}">
        Painel
      </a>
    @endcan

    <small>Operacoes</small>
    @can('menu.encomendas')
      <a class="{{ \Illuminate\Support\Str::startsWith($route, 'lacatoni.encomendas.') ? 'active' : '' }}" href="{{ route('lacatoni.encomendas.index') }}">
        Encomendas
      </a>
    @endcan
    @can('menu.estado')
      <a class="{{ $route === 'lacatoni.estado' ? 'active' : '' }}" href="{{ route('lacatoni.estado') }}">
        Estado da Encomenda
      </a>
    @endcan
    @can('menu.producao')
      <a class="{{ \Illuminate\Support\Str::startsWith($route, 'lacatoni.producao.') ? 'active' : '' }}" href="{{ route('lacatoni.producao.index') }}">
        Producao
      </a>
    @endcan
    @can('menu.entregas')
      <a class="{{ \Illuminate\Support\Str::startsWith($route, 'lacatoni.entregas.') ? 'active' : '' }}" href="{{ route('lacatoni.entregas.index') }}">
        Entregas
      </a>
    @endcan

    <small>Cadastros</small>
    @can('menu.clientes')
      <a class="{{ \Illuminate\Support\Str::startsWith($route, 'lacatoni.clientes.') ? 'active' : '' }}" href="{{ route('lacatoni.clientes.index') }}">
        Clientes
      </a>
    @endcan
    @can('menu.produtos')
      <a class="{{ \Illuminate\Support\Str::startsWith($route, 'lacatoni.produtos.') ? 'active' : '' }}" href="{{ route('lacatoni.produtos.index') }}">
        Produtos & Tecidos
      </a>
    @endcan
    @can('menu.faturas')
      <a class="{{ \Illuminate\Support\Str::startsWith($route, 'lacatoni.faturas.') ? 'active' : '' }}" href="{{ route('lacatoni.faturas.index') }}">
        Faturas
      </a>
    @endcan

    @role('admin')
      <small>Administracao</small>
      @can('menu.admin.users')
        <a class="{{ \Illuminate\Support\Str::startsWith($route, 'lacatoni.admin.users.') ? 'active' : '' }}" href="{{ route('lacatoni.admin.users.index') }}">
          Utilizadores
        </a>
      @endcan
      @can('menu.admin.roles')
        <a class="{{ \Illuminate\Support\Str::startsWith($route, 'lacatoni.admin.roles.') ? 'active' : '' }}" href="{{ route('lacatoni.admin.roles.index') }}">
          Roles
        </a>
      @endcan
    @endrole

    <form method="POST" action="{{ route('logout') }}" style="margin-top: 18px;">
      @csrf
      <button type="submit" style="width: 100%; text-align: left; border: 1px solid rgba(247, 243, 237, 0.2); background: rgba(255, 255, 255, 0.08); color: #f7f3ed; padding: 10px 14px; border-radius: 12px; font-weight: 600; cursor: pointer;">
        Sair
      </button>
    </form>
  </nav>
</aside>
