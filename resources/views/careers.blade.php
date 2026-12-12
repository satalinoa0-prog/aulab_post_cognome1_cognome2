<x-layout>
    <div class="container-fluid p-5 bg-secondary-subtle text-center">
        <div class="row justify-content-center">
            <div class="col-12">
                <h1 class="display-1">Lavora con noi</h1>
            </div>
        </div>
    </div>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8">
                <form action="{{ route('careers.submit') }}" method="POST" class="card p-5 shadow">
                    @csrf

                    {{-- 1. RUOLO - PAGINA 42 --}}
                    <div class="mb-3">
                        <label for="role" class="form-label">Per quale ruolo ti candidi?</label>
                        <select name="role" id="role" class="form-control">
                            <option value="" selected disabled>Seleziona il ruolo</option>
                            @if (!Auth::user()->is_admin)
                                <option value="admin">Amministratore</option>
                            @endif
                            @if (!Auth::user()->is_revisor)
                                <option value="revisor">Revisore</option>
                            @endif
                            @if (!Auth::user()->is_writer)
                                <option value="writer">Redattore</option>
                            @endif
                        </select>
                        @error('role')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- 2. EMAIL PRECOMPILATA --}}
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', Auth::user()->email) }}">
                        @error('email')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- 3. MESSAGGIO --}}
                    <div class="mb-3">
                        <label for="message" class="form-label">Parlaci di te</label>
                        <textarea name="message" id="message" class="form-control" rows="5">{{ old('message') }}</textarea>
                        @error('message')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3 d-flex justify-content-center flex-column align-items-center">
                        <button type="submit" class="btn btn-outline-secondary">Invia la candidatura</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-layout>