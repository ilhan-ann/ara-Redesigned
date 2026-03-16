@extends('client.layouts.app')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <button onclick="history.back()" class="back-btn">
        <i class="bi bi-arrow-left"></i>
    </button>
    <h1 class="page-title mb-0">{{ __('app.followings') }}</h1>
</div>

<div class="auth-card">
    @forelse($following as $followedUser)
        <div class="user-item">
            <a href="{{ route('users.show', $followedUser['id']) }}" class="d-flex align-items-center gap-3 text-decoration-none">
                <img src="{{ asset($followedUser['avatar'] ? 'storage/' . $followedUser['avatar'] : 'img/avatar.jpg') }}"
                     alt="Profile" class="nav-dd-avatar"
                     onerror="this.src='{{ asset('img/avatar.jpg') }}'">
                <div>
                    <div class="user-name">{{ $followedUser['name'] }} {{ $followedUser['surname'] }}</div>
                    <div class="user-username"><span>@</span>{{ $followedUser['username'] }}</div>
                </div>
            </a>
            <form action="{{ route('follow', $followedUser['id']) }}" method="POST">
                @csrf
                @if (auth()->user()->isFollow((object)$followedUser))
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

<style>
    .back-btn{display:inline-flex;align-items:center;justify-content:center;width:38px;height:38px;border-radius:10px;background:var(--card-bg);border:1.5px solid var(--border-color);color:var(--text-dark);font-size:1.1rem;transition:all .2s;flex-shrink:0;cursor:pointer}
    .back-btn:hover{border-color:var(--primary-color);color:var(--primary-color)}
    .page-title{font-size:1.5rem;font-weight:700;color:var(--text-dark);letter-spacing:-.02em}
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