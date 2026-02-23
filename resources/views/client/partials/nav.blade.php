<nav class="navbar navbar-expand-lg">
    <div class="container">

        <a class="navbar-brand" href="{{ route('posts.index') }}">
            ARA
        </a>

        <div class="d-flex align-items-center gap-2">

            <div style="position: relative;">
                <i class="bi bi-bell nav-icon"></i>
                <span class="notification-badge"></span>
            </div>

            <div class="dropdown bd-mode-toggle mx-2">
                <button class="nav-icon-btn d-flex align-items-center"
                        id="bd-theme" type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        aria-label="Toggle theme">
                    <div class="bi my-1 theme-icon-active" width="1em" height="1em"><i></i></div>
                    <span class="visually-hidden" id="bd-theme-text">Toggle theme</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end nav-dd" aria-labelledby="bd-theme-text">
                    <li>
                        <button type="button" class="nav-dd-item" data-bs-theme-value="light" aria-pressed="false">
                            <i class="bi bi-brightness-high-fill"></i>
                            {{ __('app.light') ?? 'Light' }}
                        </button>
                    </li>
                    <li>
                        <button type="button" class="nav-dd-item" data-bs-theme-value="dark" aria-pressed="false">
                            <i class="bi bi-moon-stars-fill"></i>
                            {{ __('app.dark') ?? 'Dark' }}
                        </button>
                    </li>
                    <li>
                        <button type="button" class="nav-dd-item active" data-bs-theme-value="auto" aria-pressed="true">
                            <i class="bi bi-circle-half"></i>
                            {{ __('app.auto') ?? 'Auto' }}
                        </button>
                    </li>
                </ul>
            </div>
            <div class="nav-item dropdown">
                <a class="nav-link p-0 no-caret"
                   href="#" id="navbarDropdown" role="button"
                   data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ asset($profile->avatar ? 'storage/' . $profile->avatar : 'img/avatar.jpg') }}"
                         alt="Profile" class="profile-avatar">
                </a>
                <ul class="dropdown-menu dropdown-menu-end nav-dd" aria-labelledby="navbarDropdown">
                    <li class="nav-dd-header">
                        <img src="{{ asset($profile->avatar ? 'storage/' . $profile->avatar : 'img/avatar.jpg') }}"
                             alt="Profile" class="nav-dd-avatar">
                        <div>
                            <div class="nav-dd-name">{{ auth()->user()->name }}</div>
                            <div class="nav-dd-username">{{ auth()->user()->username }}</div>
                        </div>
                    </li>

                    <li>
                        <a class="nav-dd-item" href="{{ route('profile.edit', auth()->id()) }}">
                            <i class="bi bi-pencil"></i>
                            {{ __('app.editProfile') }}
                        </a>
                    </li>

                    <li><div class="nav-dd-divider"></div></li>

                    <li>
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            <button type="submit" class="nav-dd-item nav-dd-danger">
                                <i class="bi bi-box-arrow-right"></i>
                                {{ __('app.logout') ?? 'Logout' }}
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</nav>

<style>
    .nav-icon-btn {
        background: transparent;
        border: none;
        color: var(--text-muted);
        padding: 0.4rem 0.5rem;
        border-radius: 8px;
        line-height: 1;
        cursor: pointer;
        transition: background 0.2s, color 0.2s;
    }

    .nav-icon-btn:hover,
    .nav-icon-btn[aria-expanded="true"] {
        background: var(--secondary-color);
        color: var(--primary-color);
    }

    .no-caret::after { display: none !important; }

    .nav-dd {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        box-shadow: 0 6px 24px rgba(0,0,0,0.09);
        padding: 0.4rem 0;
        min-width: 180px;
    }

    .nav-dd-header {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        padding: 0.6rem 1rem 0.75rem;
        border-bottom: 1px solid var(--border-color);
        margin-bottom: 0.3rem;
    }

    .nav-dd-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--primary-color);
        flex-shrink: 0;
    }

    .nav-dd-name {
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--text-dark);
        line-height: 1.2;
    }

    .nav-dd-username {
        font-size: 0.78rem;
        color: var(--text-muted);
    }

    .nav-dd-item {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        width: calc(100% - 0.6rem);
        margin: 0 0.3rem;
        padding: 0.55rem 0.75rem;
        font-size: 0.88rem;
        font-weight: 500;
        color: var(--text-dark);
        background: transparent;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.15s, color 0.15s;
        text-align: left;
    }

    .nav-dd-item:hover {
        background: var(--secondary-color);
        color: var(--primary-color);
    }
    .nav-dd-item.active {
        background: var(--primary-color) !important;
        color: #fff !important;
    }
    .nav-dd-danger { color: #ef4444; }
    .nav-dd-danger:hover {
        background: rgba(239, 68, 68, 0.08) !important;
        color: #ef4444 !important;
    }

    .nav-dd-divider {
        border-top: 1px solid var(--border-color);
        margin: 0.3rem 0;
    }
</style>