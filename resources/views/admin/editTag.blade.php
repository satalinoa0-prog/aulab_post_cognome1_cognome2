<x-layout>
    <div class="container-fluid p-5 bg-secondary-subtle text-center">
        <div class="row justify-content-center">
            <div class="col-12">
                <h1 class="display-1">Modifica Tag</h1>
            </div>
        </div>
    </div>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6">
                <form action="{{ route('admin.updateTag', $tag) }}" method="POST" class="card p-5 shadow">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Nome Tag</label>
                        <input type="text" name="name" class="form-control" id="name" value="{{ $tag->name }}">
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-dark">Aggiorna Tag</button>
                    <a href="{{ route('admin.dashboard') }}" class="text-secondary mt-2 text-center">Torna alla Dashboard</a>
                </form>
            </div>
        </div>
    </div>
</x-layout>