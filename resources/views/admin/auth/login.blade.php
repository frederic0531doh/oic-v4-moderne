{{-- Connexion à l'administration — page « login » d'AdminLTE v4. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Connexion — Administration OIC</title>
    <link rel="icon" href="{{ asset('images/oic/logos/oic-mark.svg') }}" type="image/svg+xml">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="login-page bg-body-secondary">
<main class="login-box">
    <div class="login-logo">
        <a href="{{ route('home') }}"><img src="{{ asset('images/oic/logos/oic-logo.svg') }}" alt="Office Ivoirien des Chargeurs"></a>
    </div>
    <div class="card">
        <div class="card-body login-card-body">
            <h1 class="login-box-msg h5">Connectez-vous à l’administration</h1>
            <form method="POST" action="{{ route('admin.login.store') }}">
                @csrf
                <div class="input-group mb-3 has-validation">
                    <input type="text" name="username" id="username" value="{{ old('username') }}" @class(['form-control', 'is-invalid' => $errors->has('username')]) placeholder="Identifiant" aria-label="Identifiant" autocomplete="username" required autofocus>
                    <div class="input-group-text"><span class="bi bi-person"></span></div>
                    @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="input-group mb-3 has-validation">
                    <input type="password" name="password" id="password" @class(['form-control', 'is-invalid' => $errors->has('password')]) placeholder="Mot de passe" aria-label="Mot de passe" autocomplete="current-password" required>
                    <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="row align-items-center">
                    <div class="col-7">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                            <label class="form-check-label" for="remember">Rester connecté</label>
                        </div>
                    </div>
                    <div class="col-5">
                        <div class="d-grid"><button type="submit" class="btn btn-primary">Connexion</button></div>
                    </div>
                </div>
            </form>
            <p class="mt-3 mb-0 small"><a href="{{ route('home') }}"><i class="bi bi-arrow-left me-1"></i>Retour au site</a></p>
        </div>
    </div>
</main>
</body>
</html>
