<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrieren - Abalo</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div id="app">
        <maintenance-banner></maintenance-banner>
        <nav id="nav-container"></nav>
        
        <main class="main-container" style="display: flex; justify-content: center; align-items: center; min-height: 80vh;">
            <div class="card" style="width: 100%; max-width: 400px;">
                <div class="card__header">
                    <h2>Registrieren</h2>
                </div>
                <div class="card__body">
                    <form action="{{ route('register') }}" method="POST" class="form">
                        @csrf
                        
                        <div class="form__group">
                            <label for="ab_name" class="form__label">Benutzername</label>
                            <input type="text" id="ab_name" name="ab_name" class="form__input" value="{{ old('ab_name') }}" required autofocus>
                            @error('ab_name')
                                <span style="color: #ef4444; font-size: 0.875rem;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form__group">
                            <label for="ab_mail" class="form__label">E-Mail</label>
                            <input type="email" id="ab_mail" name="ab_mail" class="form__input" value="{{ old('ab_mail') }}" required>
                            @error('ab_mail')
                                <span style="color: #ef4444; font-size: 0.875rem;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form__group">
                            <label for="password" class="form__label">Passwort</label>
                            <input type="password" id="password" name="password" class="form__input" required>
                            @error('password')
                                <span style="color: #ef4444; font-size: 0.875rem;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form__group">
                            <label for="password_confirmation" class="form__label">Passwort bestätigen</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form__input" required>
                        </div>

                        <button type="submit" class="btn btn--primary" style="width: 100%; margin-top: 1rem;">Registrieren</button>
                    </form>

                    <div style="text-align: center; margin-top: 1.5rem;">
                        <a href="{{ route('login') }}" style="color: var(--primary-color); text-decoration: none;">Bereits einen Account? Hier einloggen</a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
