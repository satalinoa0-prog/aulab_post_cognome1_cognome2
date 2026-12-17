<x-layout>
    <div class="container-fluid p-5 bg-secondary text-center">
        <div class="row justify-content-center">
            <div class="col-12">
                <h1 class="display-1">{{ $article->title }}</h1>
            </div>
        </div>
    </div>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 d-flex flex-column">
                <img src="{{ Storage::url($article->image) }}" class="img-fluid" alt="Immagine dell'articolo: {{ $article->title }}">
                <h2 class="text-center">{{ $article->subtitle }}</h2>
                <p class="text-center">Categoria:
                    @if($article->category)
                        <a href="{{ route('article.byCategory', $article->category) }}" class="text-capitalize fw-bold text-muted">{{ $article->category->name }}</a>
                    @else
                        <span>Nessuna categoria</span>
                    @endif
                </p>
                <p class="text-center">Tag:
                    @forelse ($article->tags as $tag)
                        <span class="badge bg-secondary">{{ $tag->name }}</span>
                    @empty
                        <span>Nessun tag</span>
                    @endforelse
                </p>
                <p class="text-muted my-3">Redatto il {{ $article->created_at->format('d/m/Y') }} da {{ $article->user->name }} - {{ $article->readDuration() }} min di lettura</p>
                <hr>
                <p>{{ $article->body }}</p>
                <div class="text-center">
                    <a href="{{ route('article.index') }}" class="btn btn-secondary">Vai alla lista degli articoli</a>
                </div>
            </div>
        </div>
    </div>

    @if ($relatedArticles->count())
        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-12">
                    <h2 class="text-center mb-4">Articoli correlati</h2>
                </div>
                @foreach ($relatedArticles as $relatedArticle)
                    <div class="col-12 col-md-4 my-3">
                        <x-card
                            :title="$relatedArticle->title"
                            :subtitle="$relatedArticle->subtitle"
                            :category="$relatedArticle->category"
                            :image="$relatedArticle->image"
                            :user="$relatedArticle->user"
                            :created_at="$relatedArticle->created_at"
                            :article="$relatedArticle"
                        />
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</x-layout>