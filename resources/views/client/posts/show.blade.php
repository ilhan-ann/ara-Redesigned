@extends('client.layouts.app')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('posts.index') }}" class="back-btn">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h1 class="page-title mb-0">{{ __('app.post') ?? 'Post' }}</h1>
</div>

@include('client.partials.post-card')

<div class="auth-card mb-4">
    <form action="{{ route('comments.store', $post->id) }}" method="post">
        @csrf
        <div class="field-group mb-0">
            <label class="field-label">{{ __('app.comment') ?? 'Comment' }}</label>
            <div class="d-flex gap-2 align-items-center">
                <input type="text" name="text" class="field-input" placeholder="{{ __('app.writeComment') ?? 'Write a comment...' }}" required>
                <button type="submit" class="btn-landing-primary flex-shrink-0">
                    <i class="bi bi-send"></i>
                    <span class="btn-send-text">{{ __('app.send') ?? 'Send' }}</span>
                </button>
            </div>
        </div>
    </form>
</div>
@foreach ($comments as $comment)
    <div class="auth-card mb-3">
        <div class="d-flex gap-3 position-relative">
            <img src="{{ asset($comment->user->avatar ? 'storage/' . $comment->user->avatar : 'img/avatar.jpg') }}"
                class="comment-avatar" alt="{{ $comment->user->getFullName() }}">

            @if ($comment->user->id == auth()->id())
                <div class="position-absolute top-0 end-0">
                    <form action="{{ route('comments.destroy', $comment->id) }}" method="post">
                        @csrf
                        @method('delete')
                        <button type="submit" class="btn-icon-danger">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            @endif

            <div class="flex-fill">
                <div class="fw-bold mb-1" style="color: var(--text-dark);">{{ $comment->user->getFullName() }}</div>
                <div class="comment-text mb-3">{{ $comment->comment }}</div>

                <details class="reply-section">
                    <summary class="reply-toggle-btn">
                        <i class="bi bi-reply"></i> {{ __('app.reply') ?? 'Reply' }}
                    </summary>
                    <div class="mt-3">
                        <form action="{{ route('comments.store', $post->id) }}" method="post">
                            @csrf
                            <input type="hidden" name="commentId" value="{{ $comment->id }}">
                            <div class="d-flex gap-2 align-items-center">
                                <input type="text" name="text" class="field-input" placeholder="{{ __('app.writeReply') ?? 'Write a reply...' }}" required>
                                <button type="submit" class="btn-landing-primary shrink-0">
                                    <i class="bi bi-send"></i>
                                    <span class="btn-send-text">{{ __('app.send') ?? 'Send' }}</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </details>

                @if ($comment->children->count() > 0)
                    <button onclick="showSubcomment(this)" class="subcomment-toggle-btn mt-2"
                        data-count="{{ $comment->children->count() }}">
                        <i class="bi bi-chat-dots"></i>
                        Show {{ $comment->children->count() }} replies
                    </button>

                    <div class="subcomments-container d-none">
                        @foreach ($comment->children as $child)
                            <div class="subcomment-item">
                                <div class="d-flex gap-3 position-relative">
                                    <img src="{{ asset($child->user->avatar ? 'storage/' . $child->user->avatar : 'img/avatar.jpg') }}"
                                        class="comment-avatar-sm" alt="{{ $child->user->getFullName() }}">

                                    @if ($comment->user->id == auth()->id())
                                        <div class="position-absolute top-0 end-0">
                                            <form action="{{ route('comments.destroy', $comment->id) }}" method="post">
                                                @csrf
                                                @method('delete')
                                                <button type="submit" class="btn-icon-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif

                                    <div>
                                        <div class="fw-bold small" style="color: var(--primary-color);">
                                            {{ $child->user->getFullName() }}
                                            <span style="color: var(--text-muted);">→ {{ $comment->user->getFullName() }}</span>
                                        </div>
                                        <div class="comment-text small">{{ $child->comment }}</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endforeach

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

    .field-group { margin-bottom: 1.25rem; }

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
        box-sizing: border-box;
        min-width: 0;
    }

    .field-input:focus {
        border-color: var(--primary-color);
        background: var(--card-bg);
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.12);
    }

    .btn-landing-primary {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.8rem 1.4rem;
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

    .btn-icon-danger {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1.5px solid #ef4444;
        background: transparent;
        color: #ef4444;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 0.85rem;
    }

    .btn-icon-danger:hover {
        background: #ef4444;
        color: #fff;
    }

    /* Мобильная адаптация */
    @media (max-width: 576px) {
        .btn-send-text {
            display: none;
        }

        .btn-landing-primary {
            padding: 0.8rem;
            width: 44px;
            height: 44px;
            justify-content: center;
            border-radius: 10px;
        }

        .btn-landing-primary i {
            margin: 0;
        }
    }
</style>

<script>
    function showSubcomment(btn) {
        const container = btn.nextElementSibling;
        container.classList.toggle('d-none');
        btn.innerHTML = container.classList.contains('d-none')
            ? `<i class="bi bi-chat-dots"></i> Show ${btn.dataset.count} replies`
            : `<i class="bi bi-chat-dots"></i> Hide replies`;
    }
</script>

@endsection