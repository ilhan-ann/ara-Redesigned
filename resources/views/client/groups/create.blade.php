@extends('client.layouts.app')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <button onclick="history.back()" class="back-btn"><i class="bi bi-arrow-left"></i></button>
    <h1 class="page-title mb-0">{{ __('app.createGroup') }}</h1>
</div>

<div class="auth-card">
    <form action="{{ route('groups.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="field-group">
            <label class="field-label">{{ __('app.groupName') }} <span class="field-required">*</span></label>
            <input type="text" name="name" class="field-input" placeholder="{{ __('app.groupNamePlaceholder') }}" value="{{ old('name') }}" required>
            @error('name')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="field-group">
            <label class="field-label">{{ __('app.groupDescription') }}</label>
            <textarea name="description" class="field-input field-textarea" placeholder="{{ __('app.groupDescPlaceholder') }}">{{ old('description') }}</textarea>
            @error('description')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div class="field-group">
            <label class="field-label">{{ __('app.avatar') }}</label>
            <input type="file" name="avatar" class="field-file" accept="image/*">
            @error('avatar')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn-landing-primary w-100 justify-content-center">
            <i class="bi bi-plus-circle"></i> {{ __('app.createGroup') }}
        </button>
    </form>
</div>

<style>
    .back-btn { display:inline-flex; align-items:center; justify-content:center; width:38px; height:38px; border-radius:10px; background:var(--card-bg); border:1.5px solid var(--border-color); color:var(--text-dark); font-size:1.1rem; transition:all .2s; flex-shrink:0; cursor:pointer; }
    .back-btn:hover { border-color:var(--primary-color); color:var(--primary-color); }
    .page-title { font-size:1.5rem; font-weight:700; color:var(--text-dark); letter-spacing:-.02em; }
    .auth-card { background:var(--card-bg); border-radius:16px; padding:1.5rem; border:1px solid var(--border-color); box-shadow:0 2px 16px rgba(0,0,0,.05); }
    .field-group { margin-bottom:1.1rem; }
    .field-label { display:block; font-size:.82rem; font-weight:600; color:var(--text-muted); margin-bottom:.4rem; }
    .field-required { color:#ef4444; }
    .field-input { width:100%; padding:.8rem 1rem; font-size:.95rem; color:var(--text-dark); background:var(--secondary-color); border:1.5px solid var(--border-color); border-radius:10px; outline:none; transition:border-color .2s,box-shadow .2s; font-family:inherit; box-sizing:border-box; }
    .field-input:focus { border-color:var(--primary-color); box-shadow:0 0 0 3px rgba(139,92,246,.12); }
    .field-textarea { resize:vertical; min-height:100px; }
    .field-file { width:100%; padding:.55rem .9rem; font-size:.85rem; color:var(--text-muted); background:var(--secondary-color); border:1.5px solid var(--border-color); border-radius:10px; cursor:pointer; }
    .field-file::file-selector-button { background:var(--primary-color); border:none; color:#fff; padding:.3rem .8rem; border-radius:6px; cursor:pointer; font-size:.8rem; margin-right:.75rem; }
    .field-error { font-size:.8rem; color:#ef4444; margin-top:.3rem; }
    .btn-landing-primary { display:inline-flex; align-items:center; gap:.6rem; padding:.8rem 1.75rem; font-size:.9rem; font-weight:500; color:#fff; background:var(--primary-color); border:1.5px solid var(--primary-color); border-radius:50px; text-decoration:none; transition:all .22s ease; cursor:pointer; white-space:nowrap; width:100%; justify-content:center; }
    .btn-landing-primary:hover { background:var(--primary-hover); border-color:var(--primary-hover); color:#fff; transform:translateY(-1px); }
</style>
@endsection