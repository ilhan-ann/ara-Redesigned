@extends('client.layouts.app')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('posts.index') }}" class="back-btn">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h2 class="mb-0 fw-bold" style="font-size:1.4rem; color: var(--text-dark);">
        {{ __('app.editPost') }}
    </h2>
</div>

<div class="auth-card" style="max-width: 100%;">
    @if ($post->image_path)
        <div class="mb-4">
            <img src="{{ asset('storage/' . $post->image_path) }}"
                 alt="Post image"
                 class="post-image"
                 style="max-height: 360px; object-fit: cover; width: 100%; border-radius: 12px;">
        </div>
    @endif
    <form action="{{ route('posts.update', $post->id) }}" method="post">
        @csrf
        @method('put')

        <div class="field-group">
            <label class="field-label" for="text">{{ __('app.text') }}</label>
            <textarea
                class="field-input @error('text') is-error @enderror"
                name="text"
                id="text"
                rows="5"
                style="border-radius: 12px; resize: vertical;"
            >{{ old('text', $post->content) }}</textarea>
            @error('text')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2 justify-content-end mt-2">
            <a href="{{ route('posts.index') }}" class="btn-landing-ghost">
                {{ __('app.cancel') ?? 'Отмена' }}
            </a>
            <button type="submit" class="btn-landing-primary">
                {{ __('app.submit') }}
                <i class="bi bi-check2"></i>
            </button>
        </div>
    </form>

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

    .auth-card {
        background: var(--card-bg);
        border-radius: 16px;
        padding: 2rem;
        border: 1px solid var(--border-color);
        box-shadow: 0 2px 16px rgba(0,0,0,0.05);
    }

    .field-group {
        margin-bottom: 1.25rem;
    }

    .field-label {
        display: block;
        font-size: 0.82rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--text-muted);
        margin-bottom: 0.5rem;
    }

    .field-input {
        width: 100%;
        padding: 0.8rem 1rem;
        font-size: 0.95rem;
        color: var(--text-dark);
        background: var(--secondary-color);
        border: 1.5px solid var(--border-color);
        border-radius: 10px;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        font-family: inherit;
    }

    .field-input:focus {
        border-color: var(--primary-color);
        background: var(--card-bg);
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.12);
    }

    .field-input.is-error { border-color: #ef4444; }

    .field-error {
        font-size: 0.8rem;
        color: #ef4444;
        margin-top: 0.35rem;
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
    }

    .btn-landing-primary:hover {
        background: var(--primary-hover);
        border-color: var(--primary-hover);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(91, 33, 182, 0.22);
    }

    .btn-landing-ghost {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.8rem 1.75rem;
        font-size: 0.9rem;
        font-weight: 500;
        color: var(--text-dark);
        background: var(--card-bg);
        border: 1.5px solid var(--border-color);
        border-radius: 10px;
        text-decoration: none;
        transition: all 0.22s ease;
        cursor: pointer;
    }

    .btn-landing-ghost:hover {
        border-color: var(--primary-color);
        color: var(--primary-color);
    }
</style>

@endsection