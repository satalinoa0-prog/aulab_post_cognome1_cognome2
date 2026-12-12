<x-layout>
    <div class="container my-5">
        <h1 class="text-center">Risultati per: "{{ $query }}"</h1>

        @if($articles->count() > 0)
            <div class="row justify-content-center mt-4">
                @foreach($articles as $article)
                    <div class="col-12 col-md-4 mb-4">
                        <div class="card h-100">
                            <img src="{{ Storage::url($article->image) }}" class="card-img-top" alt="{{ $article->title }}">
                            <div class="card-body">
                                <h5 class="card-title">{{ $article->title }}</h5>
                                <p class="card-text">{{ $article->subtitle }}</p>
                               <p class="small text-muted">{{ $article->category?->name ?? 'Senza categoria' }} - {{ $article->user->name }}</p>
                                <a href="{{ route('article.show', $article) }}" class="btn btn-primary">Leggi</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center mt-5">Nessun articolo trovato per "{{ $query }}" 😔</p>
            <div class="text-center">
                <a href="{{ route('homepage') }}" class="btn btn-secondary">Torna alla Homepage</a>
            </div>
        @endif
    </div>
</x-layout>