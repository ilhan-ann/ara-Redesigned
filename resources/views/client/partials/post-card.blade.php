<div class="post-card">
    <div class="post-header">
        <div class="post-user">
    <a href="{{ route('users.show', $post->user->id) }}">
        <img src="{{ asset($post->user->avatar ? 'storage/' . $post->user->avatar : 'img/avatar.jpg') }}"
             alt="Profile" class="nav-dd-avatar">
    </a>
    <div class="post-user-info">
        <a href="{{ route('users.show', $post->user->id) }}" class="text-decoration-none" style="color: inherit;">
            <h6>{{ $post->user->username }}</h6>
        </a>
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
    <img src="{{ asset('storage/' . $post->image_path) }}" alt="Post" class="post-image"
         onclick="event.preventDefault(); event.stopPropagation(); openLightbox(this.src)">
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
<div class="lightbox" id="lightbox" onclick="closeLightbox(event)">
    <button class="lightbox-close" onclick="document.getElementById('lightbox').classList.remove('active')">
        <i class="bi bi-x-lg"></i>
    </button>
    <img src="" alt="" class="lightbox-img" id="lightbox-img">
</div>
</div>

<style>
    .post-image {
    width: 100%;
    height: 300px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 0.75rem;
}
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
    .post-image { cursor: zoom-in; }

.lightbox {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.85);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(6px);
    animation: fadeIn 0.2s ease;
}
.lightbox.active { display: flex; }
.lightbox-img {
    max-width: 92vw;
    max-height: 88vh;
    border-radius: 12px;
    box-shadow: 0 25px 60px rgba(0,0,0,0.5);
    animation: zoomIn 0.25s ease;
}
.lightbox-close {
    position: fixed;
    top: 1.2rem;
    right: 1.2rem;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: rgba(255,255,255,0.15);
    border: none;
    color: #fff;
    font-size: 1.1rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(4px);
    transition: background 0.2s;
}
.lightbox-close:hover { background: rgba(255,255,255,0.3); }
@keyframes fadeIn { from { opacity:0; } to { opacity:1; } }
@keyframes zoomIn { from { transform:scale(0.9); opacity:0; } to { transform:scale(1); opacity:1; } }
</style>

<script>
function openLightbox(src) {
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox').classList.add('active');
    document.body.style.overflow = 'hidden';
}
function closeLightbox(e) {
    if (e.target === document.getElementById('lightbox')) {
        document.getElementById('lightbox').classList.remove('active');
        document.body.style.overflow = '';
    }
}
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        document.getElementById('lightbox').classList.remove('active');
        document.body.style.overflow = '';
    }
});
</script>