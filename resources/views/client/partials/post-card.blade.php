<div class="post-card">
    <div class="post-header">
        <div class="post-user">
            <img src="{{ asset($post->user->avatar ? 'storage/' . $post->user->avatar : 'img/avatar.jpg') }}" alt="User">
            <div class="post-user-info">
                <h6>{{ $post->user->username }}</h6>
                <small>{{ $post->created_at->diffForHumans() }}</small>
            </div>
        </div>

        @if ($post->user->id == auth()->id())
            <div class="d-flex gap-2">
                <a href="{{ route('posts.edit', $post->id) }}" class="post-action-icon">
                    <i class="bi bi-pencil"></i>
                </a>
                <form action="{{ route('posts.destroy', $post->id) }}" method="post">
                    @csrf
                    @method('delete')
                    <button type="submit" class="post-action-icon post-action-danger">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>
        @endif
    </div>
    <a href="{{ route('posts.show', $post->id) }}" class="text-decoration-none">

        @if ($post->image_path)
            <img src="{{ asset('storage/' . $post->image_path) }}" alt="Post" class="post-image">
        @endif

        @if ($post->created_at != $post->updated_at)
            <div class="post-edited">
                <i class="bi bi-pencil"></i>
                {{ __('app.edited') }}
            </div>
        @endif

        <div class="post-content short-content">
            {{ $post->content }}
        </div>
    </a>
    <div class="post-interactions">
        <button class="interaction-btn like-btn {{ $post->LikedBy(auth()->user()) ? 'liked' : '' }}"
                data-post-id="{{ $post->id }}"
                data-liked="{{ $post->LikedBy(auth()->user()) ? '1' : '0' }}"
                id="like-btn-{{ $post->id }}">
            <i class="bi bi-heart{{ $post->LikedBy(auth()->user()) ? '-fill' : '' }}"></i>
            <span class="like-count" id="like-count-{{ $post->id }}">{{ $post->likes_count }}</span>
        </button>

        <a href="{{ route('posts.show', $post->id) }}" class="interaction-btn text-decoration-none">
            <i class="bi bi-chat"></i>
            <span>{{ $post->comments_count }}</span>
        </a>

        <button class="interaction-btn ms-auto">
            <i class="bi bi-bookmark"></i>
        </button>
    </div>

</div>

<style>
    .post-action-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: none;
        background: var(--secondary-color);
        color: var(--text-muted);
        font-size: 0.9rem;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.2s, color 0.2s;
    }
    .post-action-icon:hover {
        background: var(--primary-color);
        color: #fff;
    }
    .post-action-danger:hover {
        background: #ef4444 !important;
        color: #fff !important;
    }
    .post-edited {
        font-size: 0.78rem;
        font-style: italic;
        color: var(--text-muted);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }
    .post-content {
        color: var(--text-dark);
    }
</style>