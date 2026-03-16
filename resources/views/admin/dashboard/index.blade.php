@extends('admin.layouts.app')
@section('title') Dashboard @endsection
@section('content')
<div class="container-xxl py-5">
    <div class="mb-4">
        <div style="font-size:.7rem;font-weight:600;letter-spacing:.12em;text-transform:uppercase;color:#8b5cf6;margin-bottom:.3rem;opacity:.8">Overview</div>
        <h1 style="font-size:1.75rem;font-weight:700;letter-spacing:-.02em;color:#f0f0f5">Dashboard</h1>
    </div>

    <div class="dash-grid mb-4">
        <div class="dash-card">
            <div class="dash-icon"><i class="bi bi-file-post"></i></div>
            <div class="dash-label">Total Posts</div>
            <div class="dash-val">{{ number_format($total_posts) }}</div>
        </div>
        <div class="dash-card">
            <div class="dash-icon"><i class="bi bi-people"></i></div>
            <div class="dash-label">Total Users</div>
            <div class="dash-val">{{ number_format($total_users) }}</div>
        </div>
        <div class="dash-card">
            <div class="dash-icon"><i class="bi bi-chat-dots"></i></div>
            <div class="dash-label">Comments</div>
            <div class="dash-val">{{ number_format($total_comments) }}</div>
        </div>
        <div class="dash-card">
            <div class="dash-icon"><i class="bi bi-eye"></i></div>
            <div class="dash-label">Views</div>
            <div class="dash-val">{{ number_format($total_views) }}</div>
        </div>
    </div>

    <div class="charts-row">
        <div class="chart-card"><div class="chart-label">Posts over time</div><canvas id="chartPosts" height="140"></canvas></div>
        <div class="chart-card"><div class="chart-label">Activity</div><canvas id="chartActivity" height="140"></canvas></div>
    </div>
</div>

<style>
    .dash-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
    }
    .dash-card {
        background: #111117;
        border: 1px solid rgba(255,255,255,.06);
        border-radius: 12px;
        padding: 1.35rem 1.25rem;
        transition: border-color .2s;
    }
    .dash-card:hover { border-color: rgba(139,92,246,.25); }
    .dash-icon { font-size: 1.1rem; color: #8b5cf6; margin-bottom: .85rem; opacity: .8; }
    .dash-label { font-size: .75rem; font-weight: 500; letter-spacing: .04em; color: rgba(240,240,245,.4); margin-bottom: .4rem; }
    .dash-val { font-size: 1.6rem; font-weight: 700; color: #f0f0f5; letter-spacing: -.02em; }

    .charts-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }
    .chart-card {
        background: #111117;
        border: 1px solid rgba(255,255,255,.06);
        border-radius: 12px;
        padding: 1.5rem;
        min-width: 0;
    }
    .chart-label { font-size: .85rem; font-weight: 600; color: rgba(240,240,245,.6); margin-bottom: 1.25rem; }

    @media (max-width: 992px) {
        .dash-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 768px) {
        .charts-row { grid-template-columns: 1fr; }
    }
    @media (max-width: 576px) {
        .dash-grid { grid-template-columns: repeat(2, 1fr); }
        .dash-val { font-size: 1.3rem; }
    }
</style>

<script>
    const postsCounts = @json($posts_count);
    const dates = @json($dates);
    const scaleOpts = {
        grid: { color:'rgba(255,255,255,0.04)' },
        ticks: { color:'rgba(240,240,245,0.3)', font:{ size:11 } }
    };
    const baseOpts = {
    responsive: true,
    maintainAspectRatio: true,
    plugins: { legend: { display: false }, tooltip: { boxPadding: 3 } },
    scales: { x: scaleOpts, y: scaleOpts }
};

    new Chart(document.getElementById('chartPosts'), {
        type:'line',
        data:{ labels:dates, datasets:[{ data:postsCounts, tension:.4, fill:true, backgroundColor:'rgba(139,92,246,0.08)', borderColor:'#8b5cf6', borderWidth:2, pointBackgroundColor:'#8b5cf6', pointRadius:3 }] },
        options: baseOpts
    });
    new Chart(document.getElementById('chartActivity'), {
        type:'line',
        data:{ labels:dates, datasets:[{ data:postsCounts.map(v=>Math.round(v*1.4)), tension:.4, fill:true, backgroundColor:'rgba(139,92,246,0.06)', borderColor:'rgba(139,92,246,0.5)', borderWidth:2, pointBackgroundColor:'rgba(139,92,246,0.5)', pointRadius:3 }] },
        options: baseOpts
    });
</script>
@endsection