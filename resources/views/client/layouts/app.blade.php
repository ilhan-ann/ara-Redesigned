<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield("title") {{ __('app.appName') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('./css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.min.css') }}">
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('./js/main.js') }}"></script>
    <script src="{{ asset('./js/jquery.min.js') }}"></script>
    <script src="{{ asset('./js/toast-plugin-min.js') }}"></script>
    <script src="{{ asset('./js/color-mood.js') }}"></script>
    <style>
        .sidebar, .right-sidebar {
            padding: 1rem;
        }

        .col-lg-7 {
            padding: 1rem;
        }

        @media (max-width: 992px) {
            .sidebar, .right-sidebar {
                display: none;
            }
            body {
                padding-bottom: 70px;
            }
        }

        .navbar {
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
            background-color: var(--card-bg);
        }
        .mobile-tabbar {
            display: none;
        }

        @media (max-width: 991px) {
            .mobile-tabbar {
                display: flex;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                z-index: 1000;
                background: var(--card-bg);
                border-top: 1px solid var(--border-color);
                padding: 0.4rem 0;
                padding-bottom: calc(0.4rem + env(safe-area-inset-bottom));
                box-shadow: 0 -2px 12px rgba(0,0,0,0.07);
            }
        }

        .tab-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.2rem;
            padding: 0.4rem 0;
            text-decoration: none;
            color: var(--text-muted);
            font-size: 0.7rem;
            font-weight: 500;
            transition: color 0.2s;
            position: relative;
        }

        .tab-item i {
            font-size: 1.35rem;
            line-height: 1;
            transition: transform 0.2s;
        }

        .tab-item:hover {
            color: var(--primary-color);
        }

        .tab-item:hover i,
        .tab-item.tab-active i {
            transform: translateY(-2px);
        }

        .tab-item.tab-active {
            color: var(--primary-color);
        }

        .tab-item.tab-active::before {
            content: '';
            position: absolute;
            top: 0;
            left: 25%;
            right: 25%;
            height: 2px;
            background: var(--primary-color);
            border-radius: 0 0 4px 4px;
        }

        .menu-item-danger {
            color: #ef4444 !important;
        }

        .menu-item-danger:hover {
            background: rgba(239, 68, 68, 0.08) !important;
            color: #ef4444 !important;
        }
        ::-webkit-scrollbar {
    width: 6px;
}

::-webkit-scrollbar-track {
    background: transparent;
}

::-webkit-scrollbar-thumb {
    background: var(--border-color);
    border-radius: 99px;
}

::-webkit-scrollbar-thumb:hover {
    background: var(--primary-color);
}
    </style>
</head>
<body>
    @include('client.partials.nav')
    @include('client.partials.alert')

    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-3 sidebar">
                @include('client.partials.sidebar')
            </div>

            <div class="col-lg-7">
                @yield('content')
            </div>

            <div class="col-lg-2 right-sidebar">
                {{-- Можно добавить виджеты --}}
            </div>
        </div>
    </div>
    <nav class="mobile-tabbar">
        <a href="{{ route('posts.index') }}"
           class="tab-item {{ request()->routeIs('posts.index') ? 'tab-active' : '' }}">
            <i class="bi bi-house-door"></i>
            <span>{{ __('app.home') }}</span>
        </a>

        <a href="{{ route('users.index') }}"
   class="tab-item {{ request()->routeIs('users.index') ? 'tab-active' : '' }}">
    <i class="bi bi-search"></i>
    <span>{{ __('app.search') ?? 'Search' }}</span>
</a>

        <a href="{{ route('profile.show') }}"
           class="tab-item {{ request()->routeIs('profile.show') ? 'tab-active' : '' }}">
            <i class="bi bi-person"></i>
            <span>{{ __('app.myProfile') }}</span>
        </a>
        <a href="{{ route('groups.index') }}"
   class="tab-item {{ request()->routeIs('groups.*') ? 'tab-active' : '' }}">
    <i class="bi bi-people"></i>
    <span>{{ __('app.groups') }}</span>
</a>

        <a href="{{ route('settings') }}"
           class="tab-item {{ request()->routeIs('settings') ? 'tab-active' : '' }}">
            <i class="bi bi-gear"></i>
            <span>{{ __('app.settings') }}</span>
        </a>
    </nav>

</body>
</html>