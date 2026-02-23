@extends('client.layouts.app')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <h1 class="page-title mb-0">{{ __('app.settings') }}</h1>
</div>

<div class="auth-card">

    <div class="field-label mb-3">{{ __('app.languages') }}</div>

    <div class="dropdown">
        <button class="lang-dropdown-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            {{ __('app.languages') }}
        </button>
        <ul class="dropdown-menu lang-dropdown-menu w-100">
            <li><a class="lang-dropdown-item" href="{{ route('locale', 'tm') }}">Türkmen</a></li>
            <li><a class="lang-dropdown-item" href="{{ route('locale', 'ru') }}">Русский</a></li>
            <li><a class="lang-dropdown-item" href="{{ route('locale', 'en') }}">English</a></li>
        </ul>
    </div>

</div>

<style>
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
    }

    .field-label {
        display: block;
        font-size: 0.82rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--text-muted);
    }

    .lang-dropdown-btn {
        width: 100%;
        padding: 0.85rem 1rem;
        border-radius: 10px;
        border: 1.5px solid var(--border-color);
        background: var(--secondary-color);
        color: var(--text-dark);
        font-size: 0.95rem;
        font-weight: 500;
        text-align: left;
        transition: all 0.2s;
        cursor: pointer;
    }

    .lang-dropdown-btn:hover,
    .lang-dropdown-btn:focus,
    .lang-dropdown-btn.show {
        border-color: var(--primary-color);
        color: var(--primary-color);
        background: var(--card-bg);
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.12);
        outline: none;
    }

    .lang-dropdown-menu {
        border: 1.5px solid var(--border-color);
        border-radius: 10px;
        background: var(--card-bg);
        box-shadow: 0 8px 24px rgba(0,0,0,0.08);
        padding: 0.4rem;
        margin-top: 0.4rem !important;
    }

    .lang-dropdown-item {
        display: block;
        padding: 0.75rem 1rem;
        border-radius: 8px;
        color: var(--text-dark);
        text-decoration: none;
        font-size: 0.95rem;
        font-weight: 500;
        transition: all 0.15s;
    }

    .lang-dropdown-item:hover {
        background: var(--secondary-color);
        color: var(--primary-color);
    }
</style>

@endsection