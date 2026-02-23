<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('app.appName') }} — {{ __('app.login') }}</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('./css/style.css') }}">
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    <style>
        body {
            background-color: var(--body-bg);
        }
        .auth-page {
            min-height: 100vh;
            display: grid;
            grid-template-rows: auto 1fr auto;
        }
        .auth-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.25rem 2.5rem;
            border-bottom: 1px solid var(--border-color);
        }
        .auth-logo {
            font-size: 1.4rem;
            font-weight: 700;
            text-decoration: none;
            color: var(--text-dark);
            letter-spacing: -0.01em;
        }
        .auth-logo span {
            color: var(--primary-color);
        }

        .auth-topbar-right {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: 0.88rem;
            color: var(--text-muted);
        }

        .auth-topbar-right a {
            color: var(--primary-color);
            font-weight: 500;
            text-decoration: none;
            transition: color 0.2s;
        }

        .auth-topbar-right a:hover {
            color: var(--primary-hover);
        }
        .auth-center {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1.5rem;
        }
        .auth-card {
            width: 100%;
            max-width: 420px;
            background: var(--card-bg);
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: 0 2px 16px rgba(0,0,0,0.07);
            border: 1px solid var(--border-color);
            animation: cardIn 0.5s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        @keyframes cardIn {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .auth-card-title {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.4rem;
            letter-spacing: -0.02em;
        }

        .auth-card-subtitle {
            font-size: 0.88rem;
            color: var(--text-muted);
            margin-bottom: 2rem;
        }

        .auth-card-subtitle a {
            color: var(--primary-color);
            font-weight: 500;
            text-decoration: none;
        }

        .auth-card-subtitle a:hover {
            color: var(--primary-hover);
        }

        /* ── DIVIDER ── */
        .auth-divider {
            width: 32px;
            height: 2px;
            background: var(--primary-color);
            border-radius: 2px;
            margin-bottom: 2rem;
            opacity: 0.5;
        }
        .field-group {
            margin-bottom: 1.25rem;
        }

        .field-label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 0.5rem;
        }

        .field-input {
            width: 100%;
            padding: 0.85rem 1.1rem;
            font-size: 0.95rem;
            color: var(--text-dark);
            background: var(--secondary-color);
            border: 1.5px solid var(--border-color);
            border-radius: 10px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }

        .field-input:focus {
            border-color: var(--primary-color);
            background: var(--card-bg);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.12);
        }

        .field-input.is-error {
            border-color: #ef4444;
        }

        .field-error {
            font-size: 0.82rem;
            color: #ef4444;
            margin-top: 0.4rem;
        }
        .password-wrapper {
            position: relative;
        }

        .password-wrapper .field-input {
            padding-right: 3rem;
        }

        .toggle-password {
            position: absolute;
            right: 0.9rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            padding: 0;
            cursor: pointer;
            color: var(--text-muted);
            font-size: 1.1rem;
            line-height: 1;
            transition: color 0.2s;
        }

        .toggle-password:hover {
            color: var(--primary-color);
        }

        .btn-auth {
            width: 100%;
            padding: 0.9rem;
            font-size: 0.95rem;
            font-weight: 600;
            color: #fff;
            background: var(--primary-color);
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.22s ease;
            margin-top: 0.5rem;
            letter-spacing: 0.02em;
        }

        .btn-auth:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(91, 33, 182, 0.25);
        }

        .btn-auth:active {
            transform: translateY(0);
            box-shadow: none;
        }

        .auth-footer {
            padding: 1.25rem 2.5rem;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: center;
        }

        .footer-brand {
            font-size: 0.88rem;
            font-weight: 600;
            color: var(--text-muted);
        }

        .footer-brand span { color: var(--primary-color); }

        @media (max-width: 576px) {
            .auth-topbar { padding: 1rem 1.25rem; }
            .auth-card { padding: 1.75rem 1.25rem; border-radius: 12px; }
            .auth-topbar-right .hide-mobile { display: none; }
        }
    </style>
</head>

<body>
<div class="auth-page">


    <header class="auth-topbar">
        <div class="auth-topbar-right">
            <span class="hide-mobile">{{ __('app.noAccount') ?? 'Нет аккаунта?' }}</span>
            <a href="{{ route('register') }}">{{ __('app.registerNow') }} →</a>
        </div>
    </header>

    <main class="auth-center">
        @include('client.partials.alert')

        <div class="auth-card">
            <h1 class="auth-card-title">{{ __('app.login') }}</h1>
            <p class="auth-card-subtitle">
                {{ __('app.noAccount') ?? 'Нет аккаунта?' }}
                <a href="{{ route('register') }}">{{ __('app.registerNow') }}</a>
            </p>
            <div class="auth-divider"></div>

            <form action="{{ route('login') }}" method="post">
                @csrf

                <div class="field-group">
                    <label class="field-label" for="username">{{ __('app.username') }}</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="field-input {{ $errors->has('username') ? 'is-error' : '' }}"
                        value="{{ old('username') }}"
                        autocomplete="username"
                    >
                    @error('username')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field-group">
                    <label class="field-label" for="password">{{ __('app.password') }}</label>
                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="field-input {{ $errors->has('password') ? 'is-error' : '' }}"
                            autocomplete="current-password"
                        >
                        <button type="button" class="toggle-password" onclick="togglePassword()" id="toggleBtn" aria-label="Toggle password">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn-auth">{{ __('app.submit') }}</button>
            </form>
        </div>
    </main>

    <footer class="auth-footer">
        <span class="footer-brand"><span>ÖZ</span> ARA</span>
    </footer>

</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon  = document.getElementById('eyeIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>
</body>
</html>