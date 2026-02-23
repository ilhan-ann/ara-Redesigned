@extends('client.layouts.app')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('profile.show') }}" class="back-btn">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h1 class="page-title mb-0">{{ __('app.editProfile') }}</h1>
</div>

<div class="auth-card">
    <form action="{{ route('profile.update') }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('put')

        <div class="field-group">
            <label class="field-label" for="name">{{ __('app.name') }}</label>
            <input class="field-input" type="text" name="name" id="name" value="{{ $user->name }}">
        </div>

        <div class="field-group">
            <label class="field-label" for="surname">{{ __('app.surname') }}</label>
            <input class="field-input" type="text" name="surname" id="surname" value="{{ $user->surname }}">
        </div>

        <div class="field-group">
            <label class="field-label" for="username">{{ __('app.username') }}</label>
            <input class="field-input" type="text" name="username" id="username" value="{{ $user->username }}">
        </div>

        <div class="field-group">
            <label class="field-label">{{ __('app.avatar') }}</label>
            <div class="image-upload-area" id="uploadArea" onclick="document.getElementById('image').click()">
                <input type="file" name="image" id="image" accept="image/*"
                       class="image-upload-input" onchange="previewImage(event)">
                <div class="image-upload-placeholder" id="uploadPlaceholder">
                    <i class="bi bi-person-circle" style="font-size: 2rem; color: var(--text-muted);"></i>
                    <span style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.5rem;">
                        {{ __('app.clickToUpload') ?? 'Нажмите чтобы загрузить фото' }}
                    </span>
                </div>
                <img id="imagePreview" src="" alt="Preview"
                     style="display:none; width:100%; border-radius:10px; object-fit:cover; max-height: 200px;">
            </div>
        </div>

        <div class="field-group">
            <label class="field-label" for="text">{{ __('app.bio') }}</label>
            <input class="field-input" type="text" name="text" id="text" value="{{ $profile->bio }}">
        </div>

        <div class="d-flex gap-2 justify-content-end mt-2">
            <a href="{{ route('profile.show') }}" class="btn-landing-ghost">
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
        overflow: hidden;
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
    }

    .field-input:focus {
        border-color: var(--primary-color);
        background: var(--card-bg);
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.12);
    }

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

    .image-upload-area:hover { border-color: var(--primary-color); }

    .image-upload-input { display: none; }

    .image-upload-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 2rem 1rem;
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