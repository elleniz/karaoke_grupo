<nav class="navbar navbar-expand-xl topo">
  <div class="container-fluid px-3">
    <a class="navbar-brand" href="{{ url('/') }}" style="position: relative; width: 100px; height: 60px;">
    <img src="{{ asset('imagens/logo.png') }}"
         alt="Karaokê &amp; Bar"
         style="position: absolute; width: 150px; height: auto; max-width: none; top: 50%; transform: translateY(-50%);">
</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo01" aria-controls="navbarTogglerDemo01" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarTogglerDemo01">
      <ul class="navbar-nav align-items-xl-center mb-2 mb-xl-0">
        <li class="nav-item">
          <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Início</a>
        </li>
        @if (session()->has('usuario_id'))
          <li class="nav-item">
            <a class="nav-link {{ request()->is('sala*') ? 'active' : '' }}" href="{{ url('sala') }}">Salas</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('reserva*') ? 'active' : '' }}" href="{{ url('reserva') }}">Reservas</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('playlist*') ? 'active' : '' }}" href="{{ url('playlist') }}">Playlists</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('musica*') ? 'active' : '' }}" href="{{ url('musica') }}">Músicas</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('equipamento*') ? 'active' : '' }}" href="{{ url('equipamento') }}">Equipamentos</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('produto*') ? 'active' : '' }}" href="{{ url('produto') }}">Produtos</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('compra*') ? 'active' : '' }}" href="{{ url('compra') }}">Compras</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('usuario*') ? 'active' : '' }}" href="{{ url('usuario') }}">Usuários</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->is('grafico*') ? 'active' : '' }}" href="{{ url('grafico') }}">Gráficos</a>
          </li>
          <li class="nav-item ms-xl-2">
            <a class="btn btn-indigo btn-sm" href="{{ url('logout') }}">Sair</a>
          </li>
        @else
          <li class="nav-item ms-xl-2">
            <a class="btn btn-violeta btn-sm" href="{{ url('login') }}">Entrar</a>
          </li>
        @endif
      </ul>
    </div>
  </div>
</nav>
