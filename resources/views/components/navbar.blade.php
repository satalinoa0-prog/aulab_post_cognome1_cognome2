<nav class="navbar navbar-expand-lg bg-body-tertiary shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ route('homepage') }}">The Aulab Post</a>

    <div class="collapse navbar-collapse show" id="navbarSupportedContent">
      
      {{-- SINISTRA --}}
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        {{-- COMANDO DELLA FOTO - visibile a tutti --}}
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{ route('article.index') }}">Tutti gli articoli</a>
        </li>

        @auth
          <li class="nav-item">
            <a class="nav-link" href="{{ route('article.create') }}">Inserisci un articolo</a>
          </li>
        @endauth
      </ul>

      {{-- DESTRA --}}
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        @auth
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Ciao {{ Auth::user()->name }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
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