<x-layout>
    <div class="container-fluid p-5 bg-info-subtle text-center">
        <div class="row justify-content-center">
            <div class="col-12">
                <h1 class="display-1">Benvenuto Revisore</h1>
            </div>
        </div>
    </div>

    @if (session('message'))
        <div class="alert alert-success text-center">
            {{ session('message') }}
        </div>
    @endif

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2>Ecco l'articolo da revisionare</h2>
            </div>
        </div>
    </div>

    <div class="container my-5">
        <div class="row justify-content-center">
            @if ($article)
                <div class="col-12 col-md-8">
                    <x-card
                        :title="$article->title"
                        :subtitle="$article->subtitle"
                        :category="$article->category"
                        :image="$article->image"
                        :user="$article->user"
                        :created_at="$article->created_at"
                        :article="$article"
                    />
                    <div class="d-flex justify-content-around my-3">
                        <form action="{{ route('revisor.acceptArticle', $article) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success">Accetta Articolo</button>
                        </form>
                        <form action="{{ route('revisor.rejectArticle', $article) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-danger">Rifiuta Articolo</button>
                        </form>
                    </div>
                </div>
            @else
                <div class="col-12 text-center">
                    <h3>Non ci sono articoli da revisionare</h3>
                    <a href="{{ route('homepage') }}" class="btn btn-info mt-3">Torna alla Homepage</a>
                </div>
            @endif
        </div>
    </div>
</x-layout>