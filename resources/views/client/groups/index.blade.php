@extends('client.layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="page-title mb-0">{{ __('app.groups') }}</h1>
    <a href="{{ route('groups.create') }}" class="btn-landing-primary">
        <i class="bi bi-plus-circle"></i>
        <span>{{ __('app.groupCreate') }}</span>
    </a>
</div>

@if($myGroups->count())
<div class="section-label">{{ __('app.myGroups') }}</div>
<div class="groups-list mb-4">
    @foreach($myGroups as $group)
        <a href="{{ route('groups.show', $group->id) }}" class="group-row">
            <img src="{{ asset($group->avatar ? 'storage/' . $group->avatar : 'img/avatar.jpg') }}"
                 class="group-avatar" alt="{{ $group->name }}">
            <div class="group-info">
                <div class="group-name">{{ $group->name }}</div>
                <div class="group-meta">{{ $group->members_count }} {{ __('app.groupMembers') }} · {{ __('app.groupOwnerLabel') }}</div>
            </div>
            <i class="bi bi-chevron-right group-arrow"></i>
        </a>
    @endforeach
</div>
@endif

@if($joinedGroups->count())
<div class="section-label">{{ __('app.joinedGroups') }}</div>
<div class="groups-list">
    @foreach($joinedGroups as $group)
        <a href="{{ route('groups.show', $group->id) }}" class="group-row">
            <img src="{{ asset($group->avatar ? 'storage/' . $group->avatar : 'img/avatar.jpg') }}"
                 class="group-avatar" alt="{{ $group->name }}">
            <div class="group-info">
                <div class="group-name">{{ $group->name }}</div>
                <div class="group-meta">{{ $group->members_count }} {{ __('app.groupMembers') }}</div>
            </div>
            <i class="bi bi-chevron-right group-arrow"></i>
        </a>
    @endforeach
</div>
@endif

@if($myGroups->isEmpty() && $joinedGroups->isEmpty())
<div class="auth-card text-center py-5">
    <div style="font-size:3rem; margin-bottom:1rem;">👥</div>
    <div style="font-size:1.1rem; color:var(--text-muted); margin-bottom:1.5rem;">{{ __('app.groupNoGroups') }}</div>
    <a href="{{ route('groups.create') }}" class="btn-landing-primary" style="display:inline-flex;">
        <i class="bi bi-plus-circle"></i> {{ __('app.createGroup') }}
    </a>
</div>
@endif

<style>
    .page-title { font-size:1.5rem; font-weight:700; color:var(--text-dark); letter-spacing:-.02em; }
    .btn-landing-primary { display:inline-flex; align-items:center; gap:.6rem; padding:.7rem 1.4rem; font-size:.9rem; font-weight:500; color:#fff; background:var(--primary-color); border:1.5px solid var(--primary-color); border-radius:50px; text-decoration:none; transition:all .22s ease; cursor:pointer; white-space:nowrap; }
    .btn-landing-primary:hover { background:var(--primary-hover); border-color:var(--primary-hover); color:#fff; transform:translateY(-1px); box-shadow:0 6px 20px rgba(91,33,182,.22); }
    .section-label { font-size:.75rem; font-weight:600; letter-spacing:.08em; text-transform:uppercase; color:var(--text-muted); margin-bottom:.6rem; padding-left:.25rem; }
    .auth-card { background:var(--card-bg); border-radius:16px; padding:1.5rem; border:1px solid var(--border-color); box-shadow:0 2px 16px rgba(0,0,0,.05); }
    .groups-list { background:var(--card-bg); border-radius:16px; border:1px solid var(--border-color); box-shadow:0 2px 16px rgba(0,0,0,.05); overflow:hidden; }
    .group-row { display:flex; align-items:center; gap:.9rem; padding:.85rem 1.1rem; text-decoration:none; border-bottom:1px solid var(--border-color); transition:background .15s; }
    .group-row:last-child { border-bottom:none; }
    .group-row:hover { background:rgba(91,33,182,.04); }
    .group-avatar { width:46px; height:46px; border-radius:12px; object-fit:cover; border:1.5px solid var(--border-color); flex-shrink:0; }
    .group-info { flex:1; min-width:0; }
    .group-name { font-size:.9rem; font-weight:600; color:var(--text-dark); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .group-meta { font-size:.8rem; color:var(--text-muted); }
    .group-arrow { color:var(--text-muted); font-size:.75rem; opacity:.5; }
</style>
@endsection