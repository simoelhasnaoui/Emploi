<x-guest-layout>
    <div class="mb-5">
        <h2 style="font-family: 'Clash Display', sans-serif; font-weight: 700; text-transform: uppercase; letter-spacing: -0.05em; color: var(--text-color); margin-bottom: 0.5rem;">ACCÈS PORTAL</h2>
        <p class="text-muted small uppercase" style="letter-spacing: 0.1em;">Veuillez renseigner vos identifiants</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4 text-success text-center small" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-3 text-start">
            <label for="email" class="form-label fw-semibold small text-dark">Email</label>
            <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="exemple@pole-digital.com">
            <x-input-error :messages="$errors->get('email')" class="text-danger small mt-1" />
        </div>

        <!-- Password -->
        <div class="mb-4 text-start">
            <div class="d-flex justify-content-between align-items-center">
                <label for="password" class="form-label fw-semibold small text-dark mb-0">Mot de passe</label>
                @if (Route::has('password.request'))
                    <a class="text-decoration-none small" style="color: var(--primary);" href="{{ route('password.request') }}">
                        Oublié ?
                    </a>
                @endif
            </div>
            <input id="password" class="form-control mt-2" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
            <x-input-error :messages="$errors->get('password')" class="text-danger small mt-1" />
        </div>

        <!-- Remember Me -->
        <div class="mb-4 form-check text-start">
            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
            <label for="remember_me" class="form-check-label small text-muted">
                Se souvenir de moi
            </label>
        </div>

        <div>
            <button type="submit" class="btn btn-primary w-100 text-white">
                Se connecter
            </button>
        </div>

        <div class="mt-4">
            <a href="{{ route('home') }}" class="login-back-btn w-100 d-inline-flex justify-content-center align-items-center">
                <span aria-hidden="true">←</span>
                Retour à l’accueil
            </a>
        </div>
    </form>
</x-guest-layout>
