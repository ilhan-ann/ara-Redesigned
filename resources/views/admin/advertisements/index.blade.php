@extends('admin.layouts.app')
@section('content')
<div class="container-xxl py-5">
    <div class="mb-4">
        <div class="ara-eyebrow">Manage</div>
        <h1 class="ara-title">Advertisements</h1>
    </div>

    {{-- Upload form --}}
    <div class="ara-upload-card mb-4">
        <form action="{{ route('admin.advertisements.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="ara-upload-grid">
                <div class="ara-field">
                    <label class="ara-label">Image <span class="ara-required">*</span></label>
                    <input type="file" name="image" accept="image/*" class="ara-file-input" required>
                </div>
                <div class="ara-field">
                    <label class="ara-label">Title <span class="ara-optional">(optional)</span></label>
                    <input type="text" name="title" class="ara-input" placeholder="Ad title...">
                </div>
                <div class="ara-field">
                    <label class="ara-label">URL <span class="ara-optional">(optional)</span></label>
                    <input type="url" name="url" class="ara-input" placeholder="https://...">
                </div>
                <div class="ara-field ara-field-btn">
                    <button type="submit" class="ara-add-btn">
                        <i class="bi bi-plus-lg"></i> Add
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Ads table --}}
    <div class="ara-table-wrap">
        <table class="ara-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>URL</th>
                    <th>Status</th>
                    <th><i class="bi bi-gear-fill"></i></th>
                </tr>
            </thead>
            <tbody>
                @forelse($ads as $ad)
                <tr>
                    <td class="ara-num">{{ $loop->iteration }}</td>
                    <td>
                        <img src="{{ asset('storage/' . $ad->image_path) }}"
                             class="ara-ad-thumb" alt="ad">
                    </td>
                    <td>{{ $ad->title ?? '—' }}</td>
                    <td class="ara-muted">
                        @if($ad->url)
                            <a href="{{ $ad->url }}" target="_blank" class="ara-link">{{ Str::limit($ad->url, 30) }}</a>
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.advertisements.toggle', $ad->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="ara-badge {{ $ad->is_active ? 'ara-badge-active' : 'ara-badge-inactive' }}">
                                {{ $ad->is_active ? 'Active' : 'Inactive' }}
                            </button>
                        </form>
                    </td>
                    <td>
                        <form action="{{ route('admin.advertisements.destroy', $ad->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ara-del">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; color:rgba(240,240,245,.3); padding: 2rem;">
                            No advertisements yet
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .ara-eyebrow{font-size:.7rem;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:#8b5cf6;margin-bottom:.3rem;opacity:.8}
    .ara-title{font-size:1.75rem;font-weight:700;letter-spacing:-.02em;color:#f0f0f5}
    .ara-table-wrap{background:#111117;border:1px solid rgba(255,255,255,.06);border-radius:12px;overflow:hidden}
    .ara-table{width:100%;border-collapse:collapse;font-size:.875rem}
    .ara-table thead tr{border-bottom:1px solid rgba(255,255,255,.06)}
    .ara-table thead th{padding:.85rem 1.1rem;font-size:.72rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:rgba(240,240,245,.35)}
    .ara-table tbody tr{border-bottom:1px solid rgba(255,255,255,.04);transition:background .15s}
    .ara-table tbody tr:last-child{border-bottom:none}
    .ara-table tbody tr:hover{background:rgba(139,92,246,.05)}
    .ara-table td{padding:.85rem 1.1rem;color:#f0f0f5;vertical-align:middle}
    .ara-num{color:rgba(240,240,245,.3)!important;font-size:.8rem;width:48px}
    .ara-muted{color:rgba(240,240,245,.45)!important}
    .ara-ad-thumb{width:80px;height:48px;object-fit:cover;border-radius:7px;border:1px solid rgba(255,255,255,.06)}
    .ara-link{color:#8b5cf6;text-decoration:none;font-size:.82rem}
    .ara-link:hover{color:#a78bfa}
    .ara-badge{display:inline-flex;align-items:center;padding:.25rem .7rem;font-size:.75rem;font-weight:600;border-radius:20px;cursor:pointer;border:none;transition:all .18s}
    .ara-badge-active{color:#34d399;background:rgba(52,211,153,.1);border:1px solid rgba(52,211,153,.2)}
    .ara-badge-active:hover{background:rgba(52,211,153,.18)}
    .ara-badge-inactive{color:rgba(240,240,245,.3);background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08)}
    .ara-badge-inactive:hover{background:rgba(255,255,255,.08)}
    .ara-del{display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;background:transparent;color:rgba(248,113,113,.5);border:1px solid rgba(248,113,113,.15);border-radius:7px;cursor:pointer;font-size:.85rem;transition:all .18s}
    .ara-del:hover{background:rgba(248,113,113,.1);border-color:rgba(248,113,113,.4);color:#f87171}

    /* Upload form */
    .ara-upload-card{background:#111117;border:1px solid rgba(255,255,255,.06);border-radius:12px;padding:1.25rem 1.5rem}
    .ara-upload-grid{display:grid;grid-template-columns:1fr 1fr 1fr auto;gap:1rem;align-items:end}
    @media(max-width:768px){.ara-upload-grid{grid-template-columns:1fr}}
    .ara-label{display:block;font-size:.72rem;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:rgba(240,240,245,.35);margin-bottom:.4rem}
    .ara-required{color:#f87171}
    .ara-optional{color:rgba(240,240,245,.2);font-weight:400;text-transform:none;letter-spacing:0}
    .ara-input{width:100%;padding:.6rem .9rem;font-size:.875rem;color:#f0f0f5;background:#0d0d12;border:1px solid rgba(255,255,255,.06);border-radius:8px;outline:none;transition:border-color .18s,box-shadow .18s}
    .ara-input::placeholder{color:rgba(240,240,245,.2)}
    .ara-input:focus{border-color:rgba(139,92,246,.5);box-shadow:0 0 0 3px rgba(139,92,246,.08)}
    .ara-file-input{width:100%;padding:.55rem .9rem;font-size:.82rem;color:rgba(240,240,245,.6);background:#0d0d12;border:1px solid rgba(255,255,255,.06);border-radius:8px;cursor:pointer;outline:none}
    .ara-file-input::file-selector-button{background:#8b5cf6;border:none;color:#fff;padding:.3rem .8rem;border-radius:6px;cursor:pointer;font-size:.8rem;margin-right:.75rem;transition:background .18s}
    .ara-file-input::file-selector-button:hover{background:#7c3aed}
    .ara-add-btn{display:inline-flex;align-items:center;gap:.4rem;padding:.6rem 1.25rem;font-size:.875rem;font-weight:600;color:#fff;background:#8b5cf6;border:none;border-radius:8px;cursor:pointer;transition:background .18s;white-space:nowrap}
    .ara-add-btn:hover{background:#7c3aed}
</style>
@endsection