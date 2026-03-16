<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARA — Admin</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.min.css') }}">
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:            #0d0d12;
            --card:          #111117;
            --border:        rgba(255,255,255,0.06);
            --primary:       #8b5cf6;
            --primary-hover: #7c3aed;
            --text:          #f0f0f5;
            --muted:         rgba(240,240,245,0.35);
            --danger:        #f87171;
        }

        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -10%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(139,92,246,0.07) 0%, transparent 65%);
            pointer-events: none;
            z-index: 0;
        }

        .auth-wrap {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 360px;
            padding: 1.5rem;
            animation: fadeUp 0.5s cubic-bezier(0.16,1,0.3,1) both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .logo {
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: var(--muted);
            margin-bottom: 1.75rem;
            text-align: center;
        }
        .logo span { color: var(--primary); }

        /* CARD */
        .auth-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 2.25rem 2rem;
            box-shadow: 0 8px 40px rgba(0,0,0,0.4);
        }

        .admin-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--primary);
            background: rgba(139,92,246,0.1);
            border: 1px solid rgba(139,92,246,0.2);
            padding: 0.25rem 0.65rem;
            border-radius: 20px;
            margin-bottom: 1.25rem;
        }

        .admin-pill::before {
            content: '';
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: var(--primary);
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%,100% { opacity:1; }
            50%      { opacity:0.3; }
        }

        .heading {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text);
            margin-bottom: 0.35rem;
        }

        .sub {
            font-size: 0.82rem;
            color: var(--muted);
            margin-bottom: 1.75rem;
        }

        .field { margin-bottom: 1rem; }

        .field-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 500;
            letter-spacing: 0.05em;
            color: var(--muted);
            margin-bottom: 0.45rem;
        }

        .field-input {
            width: 100%;
            padding: 0.75rem 0.9rem;
            font-size: 0.9rem;
            color: var(--text);
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--border);
            border-radius: 8px;
            outline: none;
            transition: border-color 0.18s, box-shadow 0.18s;
        }

        .field-input::placeholder { color: rgba(240,240,245,0.15); }

        .field-input:focus {
            border-color: rgba(139,92,246,0.5);
            box-shadow: 0 0 0 3px rgba(139,92,246,0.1);
        }

        .field-input.is-error { border-color: var(--danger); }

        .field-error {
            font-size: 0.75rem;
            color: var(--danger);
            margin-top: 0.35rem;
        }

        .pw-wrap { position: relative; }
        .pw-wrap .field-input { padding-right: 2.8rem; }

        .pw-toggle {
            position: absolute;
            right: 0.8rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            padding: 0;
            cursor: pointer;
            color: var(--muted);
            font-size: 0.95rem;
            line-height: 1;
            transition: color 0.18s;
        }
        .pw-toggle:hover { color: var(--primary); }

        .btn-submit {
            width: 100%;
            margin-top: 1.25rem;
            padding: 0.78rem;
            font-size: 0.88rem;
            font-weight: 600;
            color: #fff;
            background: var(--primary);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            letter-spacing: 0.01em;
            transition: background 0.18s, box-shadow 0.18s, transform 0.15s;
        }

        .btn-submit:hover {
            background: var(--primary-hover);
            box-shadow: 0 4px 18px rgba(139,92,246,0.3);
            transform: translateY(-1px);
        }

        .btn-submit:active {
            transform: translateY(0);
            box-shadow: none;
        }

        .footer {
            margin-top: 1.5rem;
            font-size: 0.75rem;
            color: rgba(240,240,245,0.2);
            text-align: center;
        }

        @media (max-width: 576px) {
            .auth-wrap { padding: 1.25rem 1rem; }
            .auth-card { padding: 1.75rem 1.25rem; }
        }
    </style>
</head>

<body>

    <div class="auth-wrap">

        <div class="logo"><span>ÖZ</span> ARA</div>

        <div class="auth-card">

            <div class="admin-pill">Admin</div>

            <h1 class="heading">Sign in</h1>
            <p class="sub">Administrator access only</p>

            @include('admin.partials.alert')

            <form action="{{ route('admin.login') }}" method="post">
                @csrf

                <div class="field">
                    <label class="field-label" for="username">Username</label>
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

                <div class="field">
                    <label class="field-label" for="password">Password</label>
                    <div class="pw-wrap">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="field-input {{ $errors->has('password') ? 'is-error' : '' }}"
                            autocomplete="current-password"
                        >
                        <button type="button" class="pw-toggle" onclick="togglePw()" aria-label="Toggle password">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn-submit">Sign in</button>
            </form>

        </div>

        <div class="footer">© ÖZ ARA</div>

    </div>

<script>
    function togglePw() {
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