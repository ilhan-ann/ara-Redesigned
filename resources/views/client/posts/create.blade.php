@extends('client.layouts.app')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('posts.index') }}" class="back-btn">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h1 class="page-title mb-0">{{ __('app.newPost') }}</h1>
</div>

<div class="auth-card" style="max-width: 100%;">

    <form action="{{ route('posts.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="field-group">
            <label class="field-label" for="text">{{ __('app.text') }}</label>
            <textarea
                class="field-input @error('text') is-error @enderror"
                name="text" id="text"
                rows="5"
                placeholder="{{ __('app.whatsOnYourMind') ?? 'Что у вас на уме?' }}"
                style="resize: vertical; border-radius: 12px;"
            >{{ old('text') }}</textarea>
            @error('text')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>
        <div class="field-group">
            <label class="field-label">{{ __('app.image') }}</label>
            <div class="image-upload-area" id="uploadArea" onclick="document.getElementById('image').click()">
                <input type="file" name="image" id="image" accept="image/*"
                       class="image-upload-input" onchange="previewImage(event)">
                <div class="image-upload-placeholder" id="uploadPlaceholder">
                    <i class="bi bi-image" style="font-size: 2rem; color: var(--text-muted);"></i>
                    <span style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.5rem;">
                        {{ __('app.clickToUpload') ?? 'Нажмите чтобы загрузить фото' }}
                    </span>
                </div>
                <img id="imagePreview" src="" alt="Preview"
                     style="display:none; width:100%; border-radius:10px; object-fit:cover; max-height: 300px;">
            </div>
            @error('image')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>
        <div class="d-flex gap-2 justify-content-end mt-2">
            <a href="{{ route('posts.index') }}" class="btn-landing-ghost">
                {{ __('app.cancel') ?? 'Отмена' }}
            </a>
            <button type="submit" class="btn-landing-primary">
                {{ __('app.submit') }}
                <i class="bi bi-send"></i>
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

    .page-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-dark);
        letter-spacing: -0.02em;
    }

    .auth-card {
        background: var(--card-bg);
        border-radius: 16px;
        padding: 2rem;
        border: 1px solid var(--border-color);
        box-shadow: 0 2px 16px rgba(0,0,0,0.05);
        overflow: hidden; /* фикс: предотвращает выход элементов за границы */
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
        box-sizing: border-box; /* фикс: ширина не выходит за 100% */
    }

    .field-input:focus {
        border-color: var(--primary-color);
        background: var(--card-bg);
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.12);
    }

    .field-input.is-error { border-color: #ef4444; }
    .field-error { font-size: 0.8rem; color: #ef4444; margin-top: 0.35rem; }

    /* Зона загрузки фото */
    .image-upload-area {
        position: relative;
        border: 2px dashed var(--border-color);
        border-radius: 12px;
        overflow: hidden;
        transition: border-color 0.2s;
        cursor: pointer;
        width: 100%;
        box-sizing: border-box;
    }

    .image-upload-area:hover {
        border-color: var(--primary-color);
    }

    .image-upload-input {
        display: none;
    }

    .image-upload-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 2.5rem 1rem;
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

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        if (!file) return;

        const preview = document.getElementById('imagePreview');
        const placeholder = document.getElementById('uploadPlaceholder');

        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            placeholder.style.display = 'none';
        };
        reader.readAsDataURL(file);
    }
</script>

@endsection