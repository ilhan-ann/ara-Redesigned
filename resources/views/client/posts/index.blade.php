@extends('client.layouts.app')

@section('content')
    @if($ads->count())
    <div class="swiper ads-swiper mb-4">
        <div class="swiper-wrapper">
            @foreach($ads as $ad)
                <div class="swiper-slide">
                    @if($ad->url)
                        <a href="{{ $ad->url }}" target="_blank">
                            <img src="{{ asset('storage/' . $ad->image_path) }}" class="ads-img" alt="{{ $ad->title }}">
                        </a>
                    @else
                        <img src="{{ asset('storage/' . $ad->image_path) }}" class="ads-img" alt="{{ $ad->title }}">
                    @endif
                    @if($ad->title)
                        <div class="ads-title">{{ $ad->title }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
    @endif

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
    .swiper { overflow: hidden; }
    .swiper-wrapper { display: flex; transition-property: transform; box-sizing: content-box; }
    .swiper-slide { flex-shrink: 0; width: 100%; position: relative; }
    .ads-swiper { border-radius: 14px; overflow: hidden; }
    .ads-img { width: 100%; height: 160px; object-fit: cover; display: block; border-radius: 12px; }
    .swiper-slide { border-radius: 12px; overflow: hidden; }
    .ads-title { position: absolute; bottom: 0; left: 0; right: 0; padding: .5rem .75rem; background: linear-gradient(transparent, rgba(0,0,0,0.6)); color: #fff; font-size: .8rem; font-weight: 500; }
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
        .btn-new-post-text { display: none; }
        .btn-new-post {
            width: 44px; height: 44px; padding: 0;
            border-radius: 50%; gap: 0; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center;
        }
        .btn-new-post i { font-size: 1.2rem; margin: 0; }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const loadMoreBtn = document.getElementById('load-more');
        if (loadMoreBtn) {
            loadMoreBtn.addEventListener('click', function () {
                const nextPage = this.dataset.nextPage;
                fetch("{{ route('posts.index') }}?page=" + nextPage, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.text())
                .then(data => {
                    const parser  = new DOMParser();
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
        @if($ads->count())
        const DELAY = 2500;
        const fill  = document.querySelector('.swiper-progressbar-fill');

        new Swiper('.ads-swiper', {
            loop: true,
            speed: 600,
            slidesPerView: 1,
            spaceBetween: 12,
            autoplay: { delay: DELAY, disableOnInteraction: false },
            breakpoints: {
                640:  { slidesPerView: 2, spaceBetween: 12 },
                1024: { slidesPerView: 3, spaceBetween: 12 },
            },
            on: {
                autoplayTimeLeft(swiper, time, progress) {
                    if (fill) {
                        fill.style.width = ((1 - progress) * 100) + '%';
                        fill.style.transitionDuration = '100ms';
                    }
                },
                slideChange() {
                    if (fill) {
                        fill.style.transitionDuration = '0ms';
                        fill.style.width = '0%';
                    }
                }
            }
        });
        @endif

    });
</script>

<script src="{{ asset('js/swiper-bundle.min.js') }}"></script>
@endsection