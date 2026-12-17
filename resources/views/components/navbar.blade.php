<nav class="navbar navbar-expand-lg bg-body-tertiary shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ route('homepage') }}">The Aulab Post</a>
    <div class="collapse navbar-collapse show" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        {{-- PAGINA 36 - VISIBILE A TUTTI, ANCHE NON LOGGATI --}}
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{ route('careers') }}">Lavora con noi</a>
        </li>
        @auth
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{ route('article.index') }}">Tutti gli articoli</a>
        </li>
          {{-- PAGINA 50 - SOLO PER I WRITER --}}
          @if (Auth::user()->is_writer)
            <li class="nav-item">
              <a class="nav-link" href="{{ route('article.create') }}">Inserisci un articolo</a>
            </li>
          @endif
        @endauth
      </ul>

      @auth
      <form action="{{ route('article.search') }}" method="GET" class="d-flex" role="search">
        <input class="form-control me-2" type="search" name="query" placeholder="Cerca articoli..." aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Cerca</button>
      </form>
      @endauth

      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        @auth
          <li class="nav-item dropdown" style="position: relative;">
            <a class="nav-link dropdown-toggle" href="#" onclick="event.preventDefault(); var m=document.getElementById('menu-logout'); if(m.style.display==='block'){m.style.display='none';}else{m.style.display='block';}">
              Ciao {{ Auth::user()->name }}
            </a>
            <ul id="menu-logout" class="dropdown-menu dropdown-menu-end" style="display: none; position: absolute; right: 0; top: 100%;">
              {{-- PAGINA 49 - LINK DASHBOARD SOLO PER ADMIN --}}
              @if (Auth::user()->is_admin)
                <li>
                  <a class="dropdown-item" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                </li>
              @endif
              {{-- PAGINA 52 - LINK DASHBOARD SOLO PER REVISOR --}}
              @if (Auth::user()->is_revisor)
                <li>
                  <a class="dropdown-item" href="{{ route('revisor.dashboard') }}">Dashboard Revisore</a>
                </li>
              @endif
              {{-- USER STORY 6 - LINK DASHBOARD SOLO PER WRITER --}}
@if (Auth::user()->is_writer)
  <li>
    <a class="dropdown-item" href="{{ route('writer.dashboard') }}">Dashboard Redattore</a>
  </li>
@endif
              <li>
                <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.querySelector('#form-logout').submit();">Logout</a>
              </li>
            </ul>
          </li>
          <form action="{{ route('logout') }}" method="POST" id="form-logout" class="d-none">
            @csrf
          </form>
        @endauth
      </ul>
    </div>
  </div>
</nav>