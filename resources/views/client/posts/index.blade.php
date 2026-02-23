@extends('client.layouts.app')

@section('content')
    <div class="create-post">
        <div class="create-post-input">
            <input type="text" class="field-input" placeholder="{{ __('app.whatsOnYourMind') }}">
            <a href="{{ route('posts.create') }}" class="btn-landing-primary btn-new-post">
                <i class="bi bi-plus-circle"></i>
                <span class="btn-new-post-text">{{ __('app.newPost') }}</span>
            </a>
        </div>
    </div>

    <div id="posts-container">
        @forelse($posts as $post)
            @include('client.partials.post-card')
        @empty
            <div class="h1 text-center">
                {{ __('app.postNotFound') }}
            </div>
        @endforelse
    </div>
    @if ($posts->hasMorePages())
        <div class="text-center mb-5">
            <button id="load-more" class="btn-load-more" data-next-page="{{ $posts->currentPage() + 1 }}">
                + {{ __('app.loadMore') }}
            </button>
        </div>
    @endif

<style>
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
        gap: 0.6rem;
        padding: 0.8rem 1.75rem;
        font-size: 0.9rem;
        font-weight: 500;
        color: #fff;
        background: var(--primary-color);
        border: 1.5px solid var(--primary-color);
        border-radius: 50px;
        text-decoration: none;
        transition: all 0.22s ease;
        cursor: pointer;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .btn-landing-primary:hover {
        background: var(--primary-hover);
        border-color: var(--primary-hover);
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(91, 33, 182, 0.22);
    }

    @media (max-width: 576px) {
        .btn-new-post-text {
            display: none;
        }

        .btn-new-post {
            width: 44px;
            height: 44px;
            padding: 0;
            border-radius: 50%;
            gap: 0;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-new-post i {
            font-size: 1.2rem;
            margin: 0;
        }
    }
</style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const loadMoreBtn = document.getElementById('load-more');

            if (loadMoreBtn) {
                loadMoreBtn.addEventListener('click', function () {
                    const nextPage = this.dataset.nextPage;

                    fetch("{{ route('posts.index') }}?page=" + nextPage, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                        .then(response => response.text())
                        .then(data => {
                            const parser = new DOMParser();
                            const htmlDoc = parser.parseFromString(data, 'text/html');
                            const newPosts = htmlDoc.getElementById('posts-container').innerHTML;

                            document.getElementById('posts-container').insertAdjacentHTML('beforeend', newPosts);

                            attachLikeButtonListeners();

                            const newButton = htmlDoc.getElementById('load-more');
                            if (newButton) {
                                loadMoreBtn.dataset.nextPage = newButton.dataset.nextPage;
                            } else {
                                loadMoreBtn.style.display = 'none';
                            }
                        });
                });
            }
        });
    </script>
@endsection