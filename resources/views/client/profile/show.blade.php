@extends('client.layouts.app')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <button onclick="history.back()" class="back-btn">
    <i class="bi bi-arrow-left"></i>
</button>
    <h1 class="page-title mb-0">{{ __('app.profile') ?? 'Profile' }}</h1>
</div>
<div class="auth-card mb-4 p-0">
    <div class="profile-cover" style="position: relative; border-radius: 16px 16px 0 0; overflow: hidden; height: 120px;">
        <div class="position-absolute top-0 end-0 p-2" style="z-index: 2;">
            <a href="{{ route('profile.edit', $user->id) }}" class="btn-icon-edit">
                <i class="bi bi-pencil"></i>
            </a>
        </div>
    </div>
    <div class="profile-info" style="text-align: center; padding-bottom: 1.5rem;">
        <img src="{{ asset($profile->avatar ? 'storage/' . $profile->avatar : 'img/avatar.jpg') }}"
             alt="Profile" class="profile-photo" style="position: relative; z-index: 1; margin-top: -50px;">
        <h5 class="profile-name">{{ $user->name . ' ' . $user->surname }}</h5>
        <p class="profile-username"><span>@</span>{{ $user->username }}</p>
        @if ($profile->bio)
            <div class="bio mt-2 text-center" style="color: var(--text-muted); font-size: 0.95rem;">
                {{ $profile->bio }}
            </div>
        @endif
        <div class="profile-stats">
            <div class="stat-item">
                <div class="stat-number">{{ $user->posts_count }}</div>
                <div class="stat-label">{{ __('app.posts') }}</div>
            </div>
            <a href="{{ route('profile.followers', $user->id) }}" class="stat-item">
                <div class="stat-number">{{ $user->followers_count }}</div>
                <div class="stat-label">{{ __('app.followers') }}</div>
</a>
            <a href="{{ route('profile.following', $user->id) }}" class="stat-item">
                <div class="stat-number">{{ $user->following_count }}</div>
                <div class="stat-label">{{ __('app.followings') }}</div>
</a>
        </div>
    </div>
</div>
<div>
    @forelse($myPosts as $post)
        @include('client.partials.post-card')
    @empty
        <div class="auth-card text-center py-5">
            <div style="font-size: 3rem; margin-bottom: 1rem;">📭</div>
            <div style="font-size: 1.1rem; color: var(--text-muted); margin-bottom: 1.5rem;">
                {{ __('app.notFoundPost') }} :(
            </div>
            <a href="{{ route('posts.create') }}" class="btn-landing-primary" style="display: inline-flex;">
                <i class="bi bi-plus-circle"></i>
                {{ __('app.addPost') }}
            </a>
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

    .btn-icon-edit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: rgba(255,255,255,0.2);
        border: 1.5px solid rgba(255,255,255,0.4);
        color: #fff;
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.2s;
        backdrop-filter: blur(4px);
    }

    .btn-icon-edit:hover {
        background: rgba(255,255,255,0.35);
        color: #fff;
    }

    .btn-landing-primary {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.8rem 1.75rem;
        font-size: 0.9rem;
        font-weight: 500;
        color: #fff;
        background: var(--primary-color);
        border: 1.5px solid var(--primary-color);
        border-radius: 10px;
        text-decoration: none;
        transition: all 0.22s ease;
        cursor: pointer;
        white-space: nowrap;
    }

    .btn-landing-primary:hover {
        background: var(--primary-hover);
        border-color: var(--primary-hover);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(91, 33, 182, 0.22);
    }
</style>

@endsection