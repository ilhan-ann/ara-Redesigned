<div class="sidebar-menu">

    <a href="{{ route('posts.index') }}"
       class="menu-item {{ request()->routeIs('posts.index') ? 'active' : '' }}">
        <i class="bi bi-house-door"></i>
        <span>{{ __('app.home') }}</span>
    </a>

    <a href="{{ route('profile.show') }}"
       class="menu-item {{ request()->routeIs('profile.show') ? 'active' : '' }}">
        <i class="bi bi-person"></i>
        <span>{{ __('app.myProfile') }}</span>
    </a>

    <a href="{{ route('users.index') }}"
       class="menu-item {{ request()->routeIs('users.index') ? 'active' : '' }}">
        <i class="bi bi-search"></i>
        <span>{{ __('app.search') ?? 'Search' }}</span>
    </a>

    <a href="{{ route('groups.index') }}"
       class="menu-item {{ request()->routeIs('groups.*') ? 'active' : '' }}">
        <i class="bi bi-people"></i>
        <span>{{ __('app.groups') ?? 'Groups' }}</span>
    </a>

    <a href="{{ route('settings') }}"
       class="menu-item {{ request()->routeIs('settings') ? 'active' : '' }}">
        <i class="bi bi-gear"></i>
        <span>{{ __('app.settings') }}</span>
    </a>

    <hr style="border-color: var(--border-color); margin: 0.5rem 0;">

    <form action="{{ route('logout') }}" method="post">
        @csrf
        <button type="submit" class="menu-item menu-item-danger">
            <i class="bi bi-box-arrow-left"></i>
            <span>{{ __('app.logout') }}</span>
        </button>
    </form>

</div>