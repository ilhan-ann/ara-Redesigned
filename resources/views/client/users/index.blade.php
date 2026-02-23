@extends('client.layouts.app')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('posts.index') }}" class="back-btn">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h1 class="page-title mb-0">{{ __('app.users') }}</h1>
</div>

<div class="auth-card">
    @forelse($users as $user)
        <div class="user-item">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('img/avatar.jpg') }}" alt="{{ $user->name }}" class="user-avatar">
                <div>
                    <div class="user-name">{{ $user->name . ' ' . $user->surname }}</div>
                    <div class="user-username">@{{ $user->username ?? '' }}</div>
                </div>
            </div>
            <form action="{{ route('follow', $user->id) }}" method="post">
                @csrf
                @if (auth()->user()->isFollow($user))
                    <button type="submit" class="btn-follow btn-following">{{ __('app.following') }}</button>
                @else
                    <button type="submit" class="btn-follow btn-follow-primary">{{ __('app.follow') }}</button>
                @endif
            </form>
        </div>
        @if (!$loop->last)
            <div class="user-divider"></div>
        @endif
    @empty
        <div class="text-center py-4" style="color: var(--text-muted); font-size: 1rem;">
            {{ __('app.userNotFound') }}
        </div>
    @endforelse
</div>

<style>
    .back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: var(--card-bg);
        border: 1.5px solid var(--border-color);
        color: var(--text-dark);
        text-decoration: none;
        font-size: 1.1rem;
        transition: all 0.2s;
        flex-shrink: 0;
    }

    .back-btn:hover {
        border-color: var(--primary-color);
        color: var(--primary-color);
    }

    .page-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-dark);
        letter-spacing: -0.02em;
    }

    .auth-card {
        background: var(--card-bg);
        border-radius: 16px;
        padding: 1rem 1.5rem;
        border: 1px solid var(--border-color);
        box-shadow: 0 2px 16px rgba(0,0,0,0.05);
    }

    .user-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.85rem 0;
    }

    .user-divider {
        height: 1px;
        background: var(--border-color);
    }

    .user-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--border-color);
    }

    .user-name {
        font-weight: 600;
        font-size: 0.95rem;
        color: var(--text-dark);
    }

    .user-username {
        font-size: 0.82rem;
        color: var(--text-muted);
    }

    .btn-follow {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1.2rem;
        font-size: 0.85rem;
        font-weight: 600;
        border-radius: 50px;
        border: 1.5px solid;
        cursor: pointer;
        transition: all 0.2s;
        white-space: nowrap;
    }

    .btn-follow-primary {
        background: var(--primary-color);
        border-color: var(--primary-color);
        color: #fff;
    }

    .btn-follow-primary:hover {
        background: var(--primary-hover);
        border-color: var(--primary-hover);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(91, 33, 182, 0.25);
    }

    .btn-following {
        background: transparent;
        border-color: var(--border-color);
        color: var(--text-muted);
    }

    .btn-following:hover {
        border-color: #ef4444;
        color: #ef4444;
        background: transparent;
    }
</style>

@endsection