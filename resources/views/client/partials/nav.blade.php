<nav class="navbar navbar-expand-lg">
    <div class="container">

        <a class="navbar-brand" href="{{ route('posts.index') }}">
            ARA
        </a>

        <div class="d-flex align-items-center gap-2">

            @auth
            <div class="notif-wrapper" id="notifWrapper">
                <button class="notif-btn" id="notifBtn" onclick="toggleNotif()">
                    <i class="bi bi-bell"></i>
                    <span class="notif-badge" id="notifBadge" style="display:none"></span>
                </button>
                <div class="notif-dropdown" id="notifDropdown" style="display:none">
                    <div class="notif-header">
                        <span>{{ __('app.notifications') ?? 'Notifications' }}</span>
                    </div>
                    <div class="notif-list" id="notifList">
                        <div class="notif-loading">{{ __('app.loading') ?? 'Loading...' }}</div>
                    </div>
                </div>
            </div>
            @endauth

            <div class="dropdown bd-mode-toggle">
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

            @auth
            <div class="nav-item dropdown">
                <a class="nav-link p-0 no-caret"
                   href="#" id="navbarDropdown" role="button"
                   data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ asset(auth()->user()->profile?->avatar ? 'storage/' . auth()->user()->profile->avatar : 'img/avatar.jpg') }}"
                         alt="Profile" class="profile-avatar">
                </a>
                <ul class="dropdown-menu dropdown-menu-end nav-dd" aria-labelledby="navbarDropdown">
                    <li class="nav-dd-header">
                        <img src="{{ asset(auth()->user()->profile?->avatar ? 'storage/' . auth()->user()->profile->avatar : 'img/avatar.jpg') }}"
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
            @endauth

            @guest
            <a href="{{ route('login') }}" class="nav-dd-item">{{ __('app.login') }}</a>
            @endguest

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

    .notif-wrapper { position:relative; }
    .notif-btn { position:relative; display:inline-flex; align-items:center; justify-content:center; width:38px; height:38px; border-radius:10px; background:var(--secondary-color); border:1.5px solid var(--border-color); color:var(--text-dark); font-size:1.1rem; cursor:pointer; transition:all .2s; }
    .notif-btn:hover { border-color:var(--primary-color); color:var(--primary-color); }
    .notif-badge { position:absolute; top:-4px; right:-4px; min-width:18px; height:18px; border-radius:99px; background:#ef4444; color:#fff; font-size:.65rem; font-weight:700; display:flex; align-items:center; justify-content:center; padding:0 4px; border:2px solid var(--card-bg); }
    .notif-dropdown { position:absolute; top:calc(100% + 8px); right:0; width:320px; background:var(--card-bg); border:1px solid var(--border-color); border-radius:16px; box-shadow:0 8px 32px rgba(0,0,0,.12); z-index:9999; overflow:hidden; }

    @media (max-width: 480px) {
        .notif-dropdown { position:fixed; top:60px; left:12px; right:12px; width:auto; border-radius:16px; }
    }

    .notif-header { padding:.85rem 1rem; font-size:.8rem; font-weight:700; color:var(--text-dark); border-bottom:1px solid var(--border-color); letter-spacing:.04em; text-transform:uppercase; }
    .notif-list { max-height:360px; overflow-y:auto; }
    .notif-item { display:flex; align-items:flex-start; gap:.75rem; padding:.75rem 1rem; border-bottom:1px solid var(--border-color); transition:background .15s; text-decoration:none; }
    .notif-item:last-child { border-bottom:none; }
    .notif-item:hover { background:rgba(91,33,182,.04); }
    .notif-item.unread { background:rgba(139,92,246,.06); }
    .notif-avatar { width:36px; height:36px; border-radius:50%; object-fit:cover; flex-shrink:0; }
    .notif-text { flex:1; font-size:.83rem; color:var(--text-dark); line-height:1.4; }
    .notif-text b { font-weight:600; }
    .notif-time { font-size:.72rem; color:var(--text-muted); margin-top:.2rem; }
    .notif-empty { padding:2rem 1rem; text-align:center; color:var(--text-muted); font-size:.9rem; }
    .notif-loading { padding:1.5rem; text-align:center; color:var(--text-muted); font-size:.85rem; }
</style>

<script>
    const noNotificationsText = "{{ __('app.noNotifications') ?? 'No notifications' }}";
    const notifLikeText = "{{ __('app.notifLike') ?? 'liked your post' }}";
    const notifCommentText = "{{ __('app.notifComment') ?? 'commented on your post' }}";
    const notifFollowText = "{{ __('app.notifFollow') ?? 'followed you' }}";
    const notifGroupText = "{{ __('app.notifGroupInvite') ?? 'invited you to a group' }}";
    const notifDefaultText = "{{ __('app.notifDefault') ?? 'New notification' }}";
    const notifTimeJustNow = "{{ __('app.justNow') ?? 'just now' }}";
    const notifTimeMin = "{{ __('app.minAgo') ?? 'min ago' }}";
    const notifTimeHour = "{{ __('app.hourAgo') ?? 'h ago' }}";
    const notifTimeDay = "{{ __('app.dayAgo') ?? 'd ago' }}";
</script>

<script>
    let notifOpen = false;

    function toggleNotif() {
        notifOpen = !notifOpen;
        const dropdown = document.getElementById('notifDropdown');
        dropdown.style.display = notifOpen ? 'block' : 'none';
        if (notifOpen) loadNotifications();
    }

    document.addEventListener('click', function(e) {
        const wrapper = document.getElementById('notifWrapper');
        if (wrapper && !wrapper.contains(e.target)) {
            notifOpen = false;
            document.getElementById('notifDropdown').style.display = 'none';
        }
    });

    function timeAgo(dateStr) {
        const diff = Math.floor((Date.now() - new Date(dateStr)) / 1000);
        if (diff < 60) return notifTimeJustNow;
        if (diff < 3600) return Math.floor(diff/60) + ' ' + notifTimeMin;
        if (diff < 86400) return Math.floor(diff/3600) + ' ' + notifTimeHour;
        return Math.floor(diff/86400) + ' ' + notifTimeDay;
    }

    function notifText(n) {
        switch(n.type) {
            case 'like':         return `<b>${n.actor.name}</b> ${notifLikeText}`;
            case 'comment':      return `<b>${n.actor.name}</b> ${notifCommentText}`;
            case 'follow':       return `<b>${n.actor.name}</b> ${notifFollowText}`;
            case 'group_invite': return `<b>${n.actor.name}</b> ${notifGroupText}`;
            default:             return notifDefaultText;
        }
    }

    function loadNotifications() {
        fetch('/notifications')
            .then(r => r.json())
            .then(data => {
                const list = document.getElementById('notifList');
                document.getElementById('notifBadge').style.display = 'none';

                if (!data.length) {
                    list.innerHTML = `<div class="notif-empty">${noNotificationsText}</div>`;
                    return;
                }

                list.innerHTML = data.map(n => `
                    <div class="notif-item ${n.is_read ? '' : 'unread'}">
                        <img src="${n.actor?.avatar ? '/storage/' + n.actor.avatar : '/img/avatar.jpg'}" class="notif-avatar" alt="">
                        <div class="notif-text">
                            ${notifText(n)}
                            <div class="notif-time">${timeAgo(n.created_at)}</div>
                        </div>
                    </div>
                `).join('');
            });
    }

    function checkUnread() {
        fetch('/notifications/unread-count')
            .then(r => r.json())
            .then(data => {
                const badge = document.getElementById('notifBadge');
                if (data.count > 0) {
                    badge.style.display = 'flex';
                    badge.textContent = data.count > 9 ? '9+' : data.count;
                } else {
                    badge.style.display = 'none';
                }
            });
    }

    checkUnread();
    setInterval(checkUnread, 30000);
</script>