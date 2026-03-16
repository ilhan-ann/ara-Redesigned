<style>
    .ara-nav {
        background: rgba(13,13,18,0.92);
        backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(255,255,255,0.06);
        padding: 0.75rem 0;
        position: sticky;
        top: 0;
        z-index: 100;
    }
    .ara-nav .container-xxl {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }
    .ara-brand {
        font-size: 1rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        color: rgba(240,240,245,0.4);
        text-decoration: none;
        flex-shrink: 0;
    }
    .ara-brand span { color: #8b5cf6; }

    .ara-links {
        display: flex;
        align-items: center;
        gap: 0.25rem;
        list-style: none;
        margin: 0;
        padding: 0;
        flex: 1;
    }
    .ara-links a {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.45rem 0.85rem;
        font-size: 0.85rem;
        font-weight: 500;
        color: rgba(240,240,245,0.45);
        text-decoration: none;
        border-radius: 8px;
        border: 1px solid transparent;
        white-space: nowrap;
        transition: color 0.18s, background 0.18s, border-color 0.18s;
    }
    .ara-links a:hover {
        color: #f0f0f5;
        background: rgba(139,92,246,0.1);
        border-color: rgba(139,92,246,0.2);
    }
    .ara-logout {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.45rem 0.9rem;
        font-size: 0.82rem;
        font-weight: 500;
        color: #f87171;
        background: transparent;
        border: 1px solid rgba(248,113,113,0.2);
        border-radius: 8px;
        cursor: pointer;
        white-space: nowrap;
        flex-shrink: 0;
        transition: background 0.18s, border-color 0.18s;
    }
    .ara-logout:hover {
        background: rgba(248,113,113,0.08);
        border-color: rgba(248,113,113,0.4);
    }
    .ara-logout .logout-text { display: inline; }

    @media (max-width: 576px) {
        .ara-links a span { display: none; }
        .ara-logout .logout-text { display: none; }
        .ara-logout { padding: 0.45rem 0.6rem; }
    }
</style>

<nav class="ara-nav">
    <div class="container-xxl">
        <a href="{{ route('admin.dashboard.index') }}" class="ara-brand"><span>ARA</span></a>

        <ul class="ara-links">
            <li><a href="{{ route('admin.users.index') }}"><i class="bi bi-people"></i> <span>Users</span></a></li>
            <li><a href="{{ route('admin.posts.index') }}"><i class="bi bi-file-post"></i> <span>Posts</span></a></li>
            <li><a href="{{ route('admin.comments.index') }}"><i class="bi bi-chat-dots"></i> <span>Comments</span></a></li>
            <li><a href="{{ route('admin.advertisements.index') }}"><i class="bi bi-megaphone"></i> <span>Ads</span></a></li>
        </ul>

        <form action="{{ route('admin.logout') }}" method="post">
            @csrf
            <button type="submit" class="ara-logout">
                <i class="bi bi-box-arrow-right"></i>
                <span class="logout-text">Logout</span>
            </button>
        </form>
    </div>
</nav>