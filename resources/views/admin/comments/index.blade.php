@extends('admin.layouts.app')
@section('content')
<div class="container-xxl py-5">
    <div class="mb-4">
        <div class="ara-eyebrow">Manage</div>
        <h1 class="ara-title">Comments</h1>
    </div>
    <form method="GET" class="ara-search mb-3">
        <div class="ara-search-wrap">
            <i class="bi bi-search ara-search-icon"></i>
            <input type="text" name="search" class="ara-search-input" placeholder="Search by comment or username..." value="{{ request('search') }}" autocomplete="off">
            @if(request('search'))
                <a href="{{ request()->url() }}" class="ara-search-clear"><i class="bi bi-x"></i></a>
            @endif
            <button type="submit" class="ara-search-btn"><i class="bi bi-search"></i></button>
        </div>
    </form>
    <div class="ara-table-wrap">
        <table class="ara-table">
            <thead>
                <tr>
                    <th>#</th><th>User</th><th>Post ID</th><th>Comment</th><th>Reply to</th><th>Date</th>
                    <th><i class="bi bi-gear-fill"></i></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($comments as $comment)
                <tr>
                    <td class="ara-num">{{ ($comments->currentPage() - 1) * $comments->perPage() + $loop->iteration }}</td>
                    <td class="ara-username">{{ $comment->user?->username ?? '—' }}</td>
                    <td class="ara-muted">#{{ $comment->post_id }}</td>
                    <td class="ara-content">{{ $comment->comment }}</td>
                    <td class="ara-muted">{{ $comment->parent_id ? '#'.$comment->parent_id : '—' }}</td>
                    <td class="ara-muted ara-mono">{{ $comment->created_at->format('d.m.y H:i') }}</td>
                    <td>
                        <form action="{{ route('admin.comments.destroy', $comment->id) }}" method="post">
                            @csrf
                            @method('delete')
                            <button type="submit" class="ara-del" onclick="return confirm('Delete this comment?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="ara-pagination mt-4">{{ $comments->links('pagination::bootstrap-5') }}</div>
</div>
<style>
    .ara-eyebrow { font-size:.7rem;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:#8b5cf6;margin-bottom:.3rem;opacity:.8; }
    .ara-title { font-size:1.75rem;font-weight:700;letter-spacing:-.02em;color:#f0f0f5; }
    .ara-search-wrap { position:relative;max-width:340px; }
    .ara-search-icon { position:absolute;left:.9rem;top:50%;transform:translateY(-50%);color:rgba(240,240,245,.3);font-size:.85rem;pointer-events:none; }
    .ara-search-input { width:100%;padding:.65rem 5.5rem .65rem 2.4rem;font-size:.875rem;color:#f0f0f5;background:#111117;border:1px solid rgba(255,255,255,.06);border-radius:10px;outline:none;transition:border-color .18s,box-shadow .18s; }
    .ara-search-input::placeholder { color:rgba(240,240,245,.2); }
    .ara-search-input:focus { border-color:rgba(139,92,246,.5);box-shadow:0 0 0 3px rgba(139,92,246,.08); }
    .ara-search-clear { position:absolute;right:2.6rem;top:50%;transform:translateY(-50%);color:rgba(240,240,245,.3);font-size:1rem;text-decoration:none;transition:color .18s; }
    .ara-search-clear:hover { color:#f87171; }
    .ara-search-btn { position:absolute;right:.4rem;top:50%;transform:translateY(-50%);display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;background:#8b5cf6;border:none;border-radius:7px;color:#fff;font-size:.85rem;cursor:pointer;transition:background .18s; }
    .ara-search-btn:hover { background:#7c3aed; }
    .ara-table-wrap { background:#111117;border:1px solid rgba(255,255,255,.06);border-radius:12px;overflow:hidden; }
    .ara-table { width:100%;border-collapse:collapse;font-size:.875rem; }
    .ara-table thead tr { border-bottom:1px solid rgba(255,255,255,.06); }
    .ara-table thead th { padding:.85rem 1.1rem;font-size:.72rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:rgba(240,240,245,.35); }
    .ara-table tbody tr { border-bottom:1px solid rgba(255,255,255,.04);transition:background .15s; }
    .ara-table tbody tr:last-child { border-bottom:none; }
    .ara-table tbody tr:hover { background:rgba(139,92,246,.05); }
    .ara-table td { padding:.85rem 1.1rem;color:#f0f0f5;vertical-align:middle; }
    .ara-num { color:rgba(240,240,245,.3)!important;font-size:.8rem;width:48px; }
    .ara-muted { color:rgba(240,240,245,.45)!important; }
    .ara-mono { font-family:monospace;font-size:.8rem; }
    .ara-username { font-weight:500; }
    .ara-content { max-width:300px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap; }
    .ara-badge { display:inline-flex;align-items:center;padding:.2rem .6rem;font-size:.75rem;font-weight:500;color:#8b5cf6;background:rgba(139,92,246,.1);border:1px solid rgba(139,92,246,.2);border-radius:20px; }
    .ara-del { display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:transparent;color:rgba(248,113,113,.5);border:1px solid rgba(248,113,113,.15);border-radius:7px;cursor:pointer;font-size:.85rem;transition:background .18s,border-color .18s,color .18s; }
    .ara-del:hover { background:rgba(248,113,113,.1);border-color:rgba(248,113,113,.4);color:#f87171; }
    .ara-ban { display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:transparent;color:rgba(248,113,113,.5);border:1px solid rgba(248,113,113,.15);border-radius:7px;cursor:pointer;font-size:.85rem;transition:background .18s,border-color .18s,color .18s; }
    .ara-ban:hover { background:rgba(248,113,113,.1);border-color:rgba(248,113,113,.4);color:#f87171; }
    .ara-ban.is-blocked { background:rgba(248,113,113,.15);border-color:rgba(248,113,113,.5);color:#f87171; }
    .ara-pagination .pagination { gap:.25rem; }
    .ara-pagination .page-link { background:#111117;border:1px solid rgba(255,255,255,.06);color:rgba(240,240,245,.45);border-radius:8px!important;padding:.4rem .75rem;font-size:.85rem;transition:all .18s; }
    .ara-pagination .page-link:hover { background:rgba(139,92,246,.1);border-color:rgba(139,92,246,.3);color:#f0f0f5; }
    .ara-pagination .page-item.active .page-link { background:#8b5cf6;border-color:#8b5cf6;color:#fff; }
    .ara-pagination .page-item.disabled .page-link { opacity:.3; }
</style>
@endsection