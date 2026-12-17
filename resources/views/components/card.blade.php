@props(['title', 'subtitle', 'category', 'image', 'user', 'created_at', 'article'])

<div class="card h-100 shadow">
    @if ($image)
        <img src="{{ Storage::url($image) }}" class="card-img-top" alt="{{ $title }}">
    @endif
    <div class="card-body d-flex flex-column">
        <h5 class="card-title">{{ $title }}</h5>
        <h6 class="card-subtitle mb-2 text-muted">{{ $subtitle }}</h6>
        <p class="card-text">
            <small>Categoria: {{ $category->name ?? $category }}</small><br>
            <small>Autore: {{ $user->name ?? $user }}</small><br>
            <small>{{ isset($created_at) ? \Carbon\Carbon::parse($created_at)->format('d/m/Y') : '' }}</small><br>
            @if (isset($article))
                <small>{{ $article->readDuration() }} min di lettura</small>
            @endif
        </p>
        @if (isset($article))
            <a href="{{ route('article.show', $article) }}" class="btn btn-primary mt-auto">Leggi l'articolo</a>
        @endif
    </div>
</div>