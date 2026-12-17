<x-layout>
    <div class="container-fluid p-5 bg-secondary-subtle text-center">
        <div class="row justify-content-center">
            <div class="col-12">
                <h1 class="display-1">Bentornato, Redattore {{ Auth::user()->name }}</h1>
            </div>
        </div>
    </div>

    @if (session('message'))
        <div class="container mt-4">
            <div class="alert alert-success text-center">
                {{ session('message') }}
            </div>
        </div>
    @endif

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12">
                <h2>I miei articoli</h2>
                <table class="table table-striped border">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Titolo</th>
                            <th scope="col">Sottotitolo</th>
                            <th scope="col">Categoria</th>
                            <th scope="col">Tag</th>
                            <th scope="col">Creato il</th>
                            <th scope="col">Stato</th>
                            <th scope="col">Azioni</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($articles as $article)
                            <tr>
                                <th scope="row">{{ $article->id }}</th>
                                <td>{{ $article->title }}</td>
                                <td>{{ $article->subtitle }}</td>
                                <td>{{ $article->category->name ?? 'Nessuna categoria' }}</td>
                                <td>
                                    @foreach ($article->tags as $tag)
                                        #{{ $tag->name }}
                                    @endforeach
                                </td>
                                <td>{{ $article->created_at->format('d/m/Y') }}</td>
                                <td>
                                    @if ($article->is_accepted === 1 || $article->is_accepted === true)
                                        <span class="badge bg-success">Accettato</span>
                                    @elseif ($article->is_accepted === 0 || $article->is_accepted === false)
                                        <span class="badge bg-danger">Rifiutato</span>
                                    @else
                                        <span class="badge bg-warning text-dark">In revisione</span>
                                    @endif
                                </td>
                                <td class="d-flex gap-1">
                                    <a href="{{ route('writer.edit', $article) }}" class="btn btn-dark">Modifica</a>
                                    <form action="{{ route('writer.destroy', $article) }}" method="POST" onsubmit="return confirm('Sei sicuro di voler cancellare questo articolo?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Cancella</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout>