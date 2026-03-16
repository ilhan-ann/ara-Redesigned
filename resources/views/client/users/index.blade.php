@extends('client.layouts.app')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <button onclick="history.back()" class="back-btn">
    <i class="bi bi-arrow-left"></i>
</button>
    <h1 class="page-title mb-0">{{ __('app.search') ?? 'Search' }}</h1>
</div>

<form method="GET" class="mb-4">
    <div class="search-wrap">
        <i class="bi bi-search search-icon"></i>
        <input type="text" name="search" class="search-input"
            placeholder="{{ __('app.searchUsers') ?? 'Search users...' }}"
            value="{{ request('search') }}" autocomplete="off" autofocus>
        @if(request('search'))
            <a href="{{ request()->url() }}" class="search-clear"><i class="bi bi-x"></i></a>
        @endif
        <button type="submit" class="search-btn"><i class="bi bi-arrow-right"></i></button>
    </div>
</form>

@if(request('search'))
<div class="auth-card">
    @forelse($users as $user)
        <div class="user-item">
            <a href="{{ route('users.show', $user->id) }}" class="d-flex align-items-center gap-3 text-decoration-none">
                <img src="{{ asset($user->avatar ? 'storage/' . $user->avatar : 'img/avatar.jpg') }}" alt="Profile" class="nav-dd-avatar">
                <div>
                    <div class="user-name">{{ $user->name . ' ' . $user->surname }}</div>
                    <div class="user-username"><span>@</span>{{ $user->username ?? '' }}</div>
                </div>
            </a>
            <form action="{{ route('follow', $user->id) }}" method="post">
                @csrf
                @if (auth()->user()->isFollow($user))
                    <button type="submit" class="btn-follow btn-following">{{ __('app.unfollow') }}</button>
                @else
                    <button type="submit" class="btn-follow btn-follow-primary">{{ __('app.follow') }}</button>
                @endif
            </form>
        </div>
        @if (!$loop->last)<div class="user-divider"></div>@endif
    @empty
        <div class="text-center py-4" style="color: var(--text-muted);">{{ __('app.userNotFound') }}</div>
    @endforelse
</div>
@endif

<style>
    .back-btn{display:inline-flex;align-items:center;justify-content:center;width:38px;height:38px;border-radius:10px;background:var(--card-bg);border:1.5px solid var(--border-color);color:var(--text-dark);text-decoration:none;font-size:1.1rem;transition:all .2s;flex-shrink:0}
    .back-btn:hover{border-color:var(--primary-color);color:var(--primary-color)}
    .page-title{font-size:1.5rem;font-weight:700;color:var(--text-dark);letter-spacing:-.02em}
    .search-wrap{position:relative}
    .search-icon{position:absolute;left:1rem;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:.95rem;pointer-events:none}
    .search-input{width:100%;padding:.85rem 5.5rem .85rem 2.6rem;font-size:.95rem;color:var(--text-dark);background:var(--card-bg);border:1.5px solid var(--border-color);border-radius:12px;outline:none;transition:border-color .2s,box-shadow .2s}
    .search-input::placeholder{color:var(--text-muted)}
    .search-input:focus{border-color:var(--primary-color);box-shadow:0 0 0 3px rgba(139,92,246,.1)}
    .search-clear{position:absolute;right:3.2rem;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:1.1rem;text-decoration:none;transition:color .2s}
    .search-clear:hover{color:#ef4444}
    .search-btn{position:absolute;right:.5rem;top:50%;transform:translateY(-50%);display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;background:var(--primary-color);border:none;border-radius:8px;color:#fff;font-size:.9rem;cursor:pointer;transition:background .2s}
    .search-btn:hover{background:var(--primary-hover)}
    .auth-card{background:var(--card-bg);border-radius:16px;padding:1rem 1.5rem;border:1px solid var(--border-color);box-shadow:0 2px 16px rgba(0,0,0,.05)}
    .user-item{display:flex;align-items:center;justify-content:space-between;padding:.85rem 0}
    .user-divider{height:1px;background:var(--border-color)}
    .user-name{font-weight:600;font-size:.95rem;color:var(--text-dark)}
    .user-username{font-size:.82rem;color:var(--text-muted)}
    .btn-follow{display:inline-flex;align-items:center;padding:.5rem 1.2rem;font-size:.85rem;font-weight:600;border-radius:50px;border:1.5px solid;cursor:pointer;transition:all .2s;white-space:nowrap}
    .btn-follow-primary{background:var(--primary-color);border-color:var(--primary-color);color:#fff}
    .btn-follow-primary:hover{background:var(--primary-hover);border-color:var(--primary-hover);transform:translateY(-1px);box-shadow:0 4px 12px rgba(91,33,182,.25)}
    .btn-following{background:transparent;border-color:var(--border-color);color:var(--text-muted)}
    .btn-following:hover{border-color:#ef4444;color:#ef4444;background:transparent}
</style>

@endsection