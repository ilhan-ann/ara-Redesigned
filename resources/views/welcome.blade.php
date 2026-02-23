<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('app.appName') }}</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('./css/style.css') }}">
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    <style>
        body {
            background-color: var(--body-bg);
        }

        .landing-page {
            min-height: 100vh;
            display: grid;
            grid-template-rows: auto 1fr auto;
        }
        .landing-topbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 1.5rem 2.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        .lang-buttons {
            display: flex;
            gap: 0.35rem;
        }
        .landing-center {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 3rem 2rem;
        }

        .welcome-label {
            font-size: 0.78rem;
            font-weight: 500;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 2.5rem;
            opacity: 0;
            animation: fadeUp 0.8s ease 0.3s forwards;
        }
        .logo-area {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 2.5rem;
            height: 110px;
        }

        .logo-word {
            display: inline-flex;
            font-size: clamp(3.5rem, 10vw, 6rem);
            font-weight: 700;
            line-height: 1;
            letter-spacing: -0.02em;
        }
        .logo-word .char {
            display: inline-block;
            opacity: 0;
            transform: translateY(30px);
        }

        #ara .char:nth-child(1) { animation: charUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.5s forwards; }
        #ara .char:nth-child(2) { animation: charUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.65s forwards; }
        #ara .char:nth-child(3) { animation: charUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.8s forwards; }

        #ara { color: var(--text-dark); }

        .logo-divider {
            width: 2px;
            height: 0;
            background: var(--primary-light);
            margin: 0 0.3em;
            opacity: 0;
            border-radius: 2px;
            align-self: center;
            transition: height 0.5s ease, opacity 0.5s ease;
        }

        .logo-divider.visible {
            height: 40%;
            opacity: 0.5;
        }

        #oz {
            color: var(--primary-color);
            opacity: 0;
            transform: translateX(-12px);
            transition: opacity 0.9s ease, transform 0.9s cubic-bezier(0.16, 1, 0.3, 1);
        }

        #oz .char {
            opacity: 0;
            transform: translateY(0);
        }

        #oz.visible .char {
            opacity: 1;
            transform: none;
            transition: opacity 0s;
        }

        #oz.visible {
            opacity: 1;
            transform: translateX(0);
        }
        .logo-inner {
            display: inline-flex;
            align-items: baseline;
            transition: transform 0.9s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .deco-line {
            width: 0;
            height: 1px;
            background: var(--border-color);
            margin: 0 auto 2.5rem;
            animation: expandLine 0.6s ease 1.6s forwards;
        }

        .landing-actions {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
            justify-content: center;
            opacity: 0;
            animation: fadeUp 0.7s ease 1.8s forwards;
        }

        .btn-landing-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.85rem 2rem;
            font-size: 0.9rem;
            font-weight: 500;
            color: #fff;
            background: var(--primary-color);
            border: 1.5px solid var(--primary-color);
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.22s ease;
        }

        .btn-landing-primary:hover {
            background: var(--primary-hover);
            border-color: var(--primary-hover);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(91, 33, 182, 0.25);
        }

        .btn-landing-primary:active { transform: translateY(0); box-shadow: none; }

        .btn-landing-ghost {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.85rem 2rem;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-dark);
            background: var(--card-bg);
            border: 1.5px solid var(--border-color);
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.22s ease;
        }

        .btn-landing-ghost:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }

        .btn-landing-ghost:active { transform: translateY(0); box-shadow: none; }

        /* ── FOOTER ── */
        .landing-footer {
            padding: 1.5rem 2.5rem;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: center;
        }

        .footer-brand {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-muted);
            letter-spacing: 0.04em;
        }

        .footer-brand span { color: var(--primary-color); }

        @keyframes charUp {
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes expandLine {
            to { width: 48px; }
        }

        @media (max-width: 576px) {
            .landing-topbar { padding: 1.25rem 1.5rem; }
            .logo-area { height: 80px; }
            .landing-actions {
                flex-direction: column;
                width: 100%;
                max-width: 300px;
            }
            .btn-landing-primary,
            .btn-landing-ghost { justify-content: center; }
        }
    </style>
</head>

<body>
    <div class="landing-page">

        <header class="landing-topbar">
            <div class="lang-buttons">
                <a href="{{ route('locale', 'tm') }}" class="btn btn-sm btn-outline-dark">TM</a>
                <a href="{{ route('locale', 'ru') }}" class="btn btn-sm btn-outline-dark">RU</a>
                <a href="{{ route('locale', 'en') }}" class="btn btn-sm btn-outline-dark">EN</a>
            </div>
        </header>

        <main class="landing-center">
            <p class="welcome-label">{{ __('app.welcome') }}</p>

            <div class="logo-area">
                <div class="logo-inner" id="logoInner">
                    <div class="logo-word" id="oz">
                        <span class="char">Ö</span>
                        <span class="char">Z</span>
                    </div>
                    <div class="logo-divider" id="logoDivider"></div>
                    <div class="logo-word" id="ara">
                        <span class="char">A</span>
                        <span class="char">R</span>
                        <span class="char">A</span>
                    </div>
                </div>
            </div>

            <div class="deco-line"></div>

            <div class="landing-actions">
                <a href="{{ route('login') }}" class="btn-landing-primary">
                    {{ __('app.login') }}
                    <i class="bi bi-box-arrow-in-right"></i>
                </a>
                <a href="{{ route('register') }}" class="btn-landing-ghost">
                    {{ __('app.registerNow') }}
                    <i class="bi bi-person-plus"></i>
                </a>
            </div>
        </main>
        <footer class="landing-footer">
            <span class="footer-brand"><span>ÖZ</span> ARA</span>
        </footer>

    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const logoInner  = document.getElementById('logoInner');
        const oz         = document.getElementById('oz');
        const divider    = document.getElementById('logoDivider');
        function getOzOffset() {
            // oz + divider ширина
            return (oz.offsetWidth + divider.offsetWidth) / 2;
        }

        function initPosition() {
            logoInner.style.transition = 'none';
            logoInner.style.transform  = `translateX(${getOzOffset()}px)`;
        }

        initPosition();

        function showOz() {
            logoInner.style.transition = 'transform 0.9s cubic-bezier(0.16, 1, 0.3, 1)';
            logoInner.style.transform  = 'translateX(0)';
            oz.classList.add('visible');
            setTimeout(() => divider.classList.add('visible'), 300);
        }

        function hideOz() {
            divider.classList.remove('visible');
            setTimeout(() => {
                oz.classList.remove('visible');
                logoInner.style.transition = 'transform 0.9s cubic-bezier(0.16, 1, 0.3, 1)';
                logoInner.style.transform  = `translateX(${getOzOffset()}px)`;
            }, 200);
        }

        setTimeout(showOz, 1400);

        setInterval(() => {
            hideOz();
            setTimeout(showOz, 2200);
        }, 8000);
    });
    </script>
</body>

</html>