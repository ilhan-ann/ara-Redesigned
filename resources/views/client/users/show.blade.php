@extends('client.layouts.app')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <button onclick="history.back()" class="back-btn">
    <i class="bi bi-arrow-left"></i>
</button>
    <h1 class="page-title mb-0">{{ $user->username }}</h1>
</div>

<div class="auth-card mb-4 p-0">
    <div class="profile-cover" style="border-radius: 16px 16px 0 0; overflow: hidden; height: 120px;"></div>
    <div class="profile-info" style="text-align: center; padding-bottom: 1.5rem;">
        <img src="{{ asset($user->avatar ? 'storage/' . $user->avatar : 'img/avatar.jpg') }}"
             alt="Profile" class="profile-photo" style="position: relative; z-index: 1; margin-top: -50px;">
        <h5 class="profile-name">{{ $user->name . ' ' . $user->surname }}</h5>
        <p class="profile-username"><span>@</span>{{ $user->username }}</p>

        @if($user->profile?->bio)
            <div class="bio mt-2 text-center" style="color: var(--text-muted); font-size: 0.95rem;">
                {{ $user->profile->bio }}
            </div>
        @endif

        <div class="profile-stats">
            <div class="stat-item">
                <div class="stat-number">{{ $user->posts_count }}</div>
                <div class="stat-label">{{ __('app.posts') }}</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $user->followers_count }}</div>
                <div class="stat-label">{{ __('app.followers') }}</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $user->following_count }}</div>
                <div class="stat-label">{{ __('app.followings') }}</div>
            </div>
        </div>

        <form action="{{ route('follow', $user->id) }}" method="post" class="mt-3">
            @csrf
            @if (auth()->user()->isFollow($user))
                <button type="submit" class="btn-follow btn-following">{{ __('app.unfollow') }}</button>
            @else
                <button type="submit" class="btn-follow btn-follow-primary">{{ __('app.follow') }}</button>
            @endif
        </form>
    </div>
</div>

<div>
    @forelse($posts as $post)
        @include('client.partials.post-card')
    @empty
        <div class="auth-card text-center py-5">
            <div style="font-size: 3rem; margin-bottom: 1rem;">📭</div>
            <div style="font-size: 1.1rem; color: var(--text-muted);">
                {{ __('app.notFoundPost') }} :(
            </div>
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
        padding: 1.5rem;
        border: 1px solid var(--border-color);
        box-shadow: 0 2px 16px rgba(0,0,0,0.05);
    }
    .btn-follow {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1.5rem;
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
        box-shadow: 0 4px 12px rgba(91,33,182,0.25);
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