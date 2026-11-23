<x-layout>
    <div class="container-fluid py-5 bg-dark text-white text-center shadow-sm">
        <div class="container">
            <h1 class="display-4 fw-bold mb-2">The Aulab Post</h1>
            <p class="lead text-light-emphasis mb-0">Leggi gli ultimi articoli o accedi al tuo account</p>
        </div>
    </div>

    @if (session('message'))
        <div class="container mt-4">
            <div class="alert alert-success text-center">
                {{ session('message') }}
            </div>
        </div>
    @endif

    @guest
        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-10 col-md-7 col-lg-5">
                    <div class="card border-0 shadow-lg rounded-4">
                        <div class="card-body p-4 p-md-5">
                            <h2 class="h4 fw-bold text-center mb-1">Bentornato</h2>
                            <p class="text-muted text-center small mb-4">Inserisci le tue credenziali per accedere</p>

                            <form action="{{ route('login') }}" method="POST">
                                @csrf

                                <div class="form-floating mb-3">
                                    <input
                                        type="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        id="email"
                                        name="email"
                                        placeholder="nome@esempio.it"
                                        value="{{ old('email') }}"
                                        required
                                        autofocus
                                    >
                                    <label for="email">Indirizzo email</label>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-floating mb-4">
                                    <input
                                        type="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        id="password"
                                        name="password"
                                        placeholder="Password"
                                        required
                                    >
                                    <label for="password">Password</label>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-grid mb-3">
                                    <button type="submit" class="btn btn-primary btn-lg rounded-3">
                                        Accedi
                                    </button>
                                </div>

                                <p class="text-center text-muted small mb-0">
                                    Non sei registrato?
                                    <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">
                                        Registrati
                                    </a>
                                </p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endguest

    {{-- SEZIONE ARTICOLI --}}
    <div class="container my-5">
        <div class="row justify-content-evenly">
            @foreach ($articles as $article)
                <div class="col-12 col-md-3">
                    <div class="card" style="width: 18rem;">
                        <img src="{{ Storage::url($article->image) }}" class="card-img-top" alt="Immagine dell'articolo: {{ $article->title }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $article->title }}</h5>
                            <p class="card-subtitle">{{ $article->subtitle }}</p>
                            <p class="small text-muted">Categoria:
                                <a href="{{ route('article.byCategory', $article->category) }}" class="text-capitalize text-muted">{{ $article->category->name }}</a>
                            </p>
                        </div>
                        <div class="card-footer d-flex justify-content-between align-items-center">
                            <p>Redatto il {{ $article->created_at->format('d/m/Y') }} <br> da {{ $article->user->name }}</p>
                            <a href="{{ route('article.show', $article) }}" class="btn btn-outline-secondary">Leggi</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-layout>