<x-guest-layout>
    @php
        $title = 'Connexion';
    @endphp

    <!-- Session Status -->
    @if (session('status'))
        <div class="alert alert-info mb-4">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="form-outline mb-4">
            <input type="text" id="telephone" class="form-control @error('telephone') is-invalid @enderror" name="telephone" value="{{ old('telephone') }}" required autofocus autocomplete="username" />
            <label class="form-label" for="telephone">Télephone</label>
            @error('telephone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-outline mb-4">
            <input type="password" id="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" />
            <label class="form-label" for="password">Mot de passe</label>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Additional options -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember_me" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember_me">Se souvenir de moi</label>
                </div>
            </div>
            {{-- <div class="col-md-6 text-end">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-primary">Mot de passe oublié ?</a>
                @endif
            </div> --}}
        </div>

        <!-- Submit button -->
        <button type="submit" class="btn btn-primary btn-block shadow-0 mb-4">Se connecter</button>

        <!-- Register link -->
        <div class="text-center">
            <p>Pas encore membre ? <a href="{{ route('register') }}" class="text-primary fw-bold">Créer un compte</a></p>
        </div>
    </form>
</x-guest-layout>
