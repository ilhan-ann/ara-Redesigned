@extends('client.layouts.app')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <button onclick="history.back()" class="back-btn"><i class="bi bi-arrow-left"></i></button>
    <div>
        <h1 class="page-title mb-0">{{ $group->name }}</h1>
        <p class="page-sub mb-0">{{ $group->members_count }} {{ __('app.groupMembers') }}</p>
    </div>
</div>

<div class="auth-card mb-4">
    <div class="d-flex align-items-center gap-3 mb-3">
        <img src="{{ asset($group->avatar ? 'storage/' . $group->avatar : 'img/avatar.jpg') }}"
             class="group-header-avatar" alt="{{ $group->name }}">
        <div>
            <div class="group-header-name">{{ $group->name }}</div>
            @if($group->description)
                <div class="group-header-desc">{{ $group->description }}</div>
            @endif
            <div class="group-header-owner">{{ __('app.groupOwnerLabel') }}: {{ $group->owner->name }} {{ $group->owner->surname }}</div>
        </div>
    </div>
    @if($group->owner_id === auth()->id())
        <form action="{{ route('groups.invite', $group->id) }}" method="POST" class="invite-form">
            @csrf
            <input type="text" name="username" class="field-input" placeholder="{{ __('app.groupInvitePlaceholder') }}">
            <button type="submit" class="btn-invite"><i class="bi bi-person-plus"></i></button>
        </form>
        @if(session('success'))<div class="alert-success mt-2">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert-error mt-2">{{ session('error') }}</div>@endif
    @endif
</div>

@if($members->count())
<div class="auth-card mb-4 p-0">
    <div class="members-header">{{ __('app.groupMembers') }}</div>
    @foreach($members as $member)
        <div class="member-row {{ $loop->last ? 'last' : '' }}">
            <a href="{{ route('users.show', $member->id) }}" class="member-link">
                <img src="{{ asset($member->profile?->avatar ? 'storage/' . $member->profile->avatar : 'img/avatar.jpg') }}"
                     class="member-avatar" alt="{{ $member->name }}">
                <div class="member-info">
                    <div class="member-name">{{ $member->name }} {{ $member->surname }}</div>
                    <div class="member-username"><span>@</span>{{ $member->username }}</div>
                </div>
            </a>
            @if($group->owner_id === auth()->id())
                <form action="{{ route('groups.kick', [$group->id, $member->id]) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-kick"><i class="bi bi-x-lg"></i></button>
                </form>
            @endif
        </div>
    @endforeach
</div>
@endif

@if($group->owner_id === auth()->id())
<div class="auth-card mb-4">
    <a href="{{ route('posts.create') }}?group_id={{ $group->id }}" class="btn-landing-primary" style="display:inline-flex;">
        <i class="bi bi-plus-circle"></i> {{ __('app.groupAddPost') }}
    </a>
</div>
@endif

@forelse($posts as $post)
    @include('client.partials.post-card')
@empty
    <div class="auth-card text-center py-5">
        <div style="font-size:3rem; margin-bottom:1rem;">📭</div>
        <div style="font-size:1.1rem; color:var(--text-muted);">{{ __('app.groupNoPostsYet') }}</div>
    </div>
@endforelse

@if($group->owner_id === auth()->id())
<div class="text-center mt-4 mb-5">
    <form action="{{ route('groups.destroy', $group->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-danger" onclick="return confirm('{{ __('app.groupDeleteConfirm') }}')">
            <i class="bi bi-trash"></i> {{ __('app.groupDeleteGroup') }}
        </button>
    </form>
</div>
@endif

<style>
    .back-btn { display:inline-flex; align-items:center; justify-content:center; width:38px; height:38px; border-radius:10px; background:var(--card-bg); border:1.5px solid var(--border-color); color:var(--text-dark); font-size:1.1rem; transition:all .2s; flex-shrink:0; cursor:pointer; }
    .back-btn:hover { border-color:var(--primary-color); color:var(--primary-color); }
    .page-title { font-size:1.3rem; font-weight:700; color:var(--text-dark); letter-spacing:-.02em; line-height:1.2; }
    .page-sub { font-size:.82rem; color:var(--text-muted); }
    .auth-card { background:var(--card-bg); border-radius:16px; padding:1.25rem; border:1px solid var(--border-color); box-shadow:0 2px 16px rgba(0,0,0,.05); }
    .group-header-avatar { width:60px; height:60px; border-radius:14px; object-fit:cover; border:2px solid var(--border-color); flex-shrink:0; }
    .group-header-name { font-size:1.1rem; font-weight:700; color:var(--text-dark); }
    .group-header-desc { font-size:.85rem; color:var(--text-muted); margin-top:.2rem; }
    .group-header-owner { font-size:.8rem; color:var(--text-muted); margin-top:.3rem; }
    .invite-form { display:flex; gap:.6rem; margin-top:1rem; }
    .field-input { width:100%; padding:.7rem 1rem; font-size:.9rem; color:var(--text-dark); background:var(--secondary-color); border:1.5px solid var(--border-color); border-radius:10px; outline:none; transition:border-color .2s; font-family:inherit; box-sizing:border-box; }
    .field-input:focus { border-color:var(--primary-color); box-shadow:0 0 0 3px rgba(139,92,246,.12); }
    .btn-invite { display:inline-flex; align-items:center; justify-content:center; width:42px; height:42px; border-radius:10px; background:var(--primary-color); border:none; color:#fff; font-size:1rem; cursor:pointer; flex-shrink:0; transition:background .2s; }
    .btn-invite:hover { background:var(--primary-hover); }
    .alert-success { font-size:.85rem; color:#22c55e; padding:.4rem .75rem; background:rgba(34,197,94,.08); border-radius:8px; }
    .alert-error { font-size:.85rem; color:#ef4444; padding:.4rem .75rem; background:rgba(239,68,68,.08); border-radius:8px; }
    .members-header { font-size:.75rem; font-weight:600; letter-spacing:.08em; text-transform:uppercase; color:var(--text-muted); padding:.85rem 1.1rem; border-bottom:1px solid var(--border-color); }
    .member-row { display:flex; align-items:center; gap:.9rem; padding:.75rem 1.1rem; border-bottom:1px solid var(--border-color); }
    .member-row.last { border-bottom:none; }
    .member-link { display:flex; align-items:center; gap:.9rem; flex:1; min-width:0; text-decoration:none; }
    .member-avatar { width:40px; height:40px; border-radius:50%; object-fit:cover; border:1.5px solid var(--border-color); flex-shrink:0; }
    .member-info { flex:1; min-width:0; }
    .member-name { font-size:.88rem; font-weight:600; color:var(--text-dark); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
    .member-username { font-size:.78rem; color:var(--text-muted); }
    .btn-kick { display:inline-flex; align-items:center; justify-content:center; width:28px; height:28px; border-radius:7px; background:transparent; border:1px solid rgba(239,68,68,.2); color:rgba(239,68,68,.5); font-size:.75rem; cursor:pointer; transition:all .18s; flex-shrink:0; }
    .btn-kick:hover { background:rgba(239,68,68,.1); border-color:rgba(239,68,68,.5); color:#ef4444; }
    .btn-landing-primary { display:inline-flex; align-items:center; gap:.6rem; padding:.75rem 1.5rem; font-size:.9rem; font-weight:500; color:#fff; background:var(--primary-color); border:1.5px solid var(--primary-color); border-radius:50px; text-decoration:none; transition:all .22s; cursor:pointer; white-space:nowrap; }
    .btn-landing-primary:hover { background:var(--primary-hover); color:#fff; transform:translateY(-1px); }
    .btn-danger { display:inline-flex; align-items:center; gap:.5rem; padding:.6rem 1.25rem; font-size:.85rem; font-weight:500; color:#ef4444; background:transparent; border:1.5px solid rgba(239,68,68,.3); border-radius:50px; cursor:pointer; transition:all .2s; }
    .btn-danger:hover { background:rgba(239,68,68,.08); border-color:#ef4444; }
</style>
@endsection