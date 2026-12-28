@extends('layouts.app')

@section('title', 'معرض السيناريوهات - توأم غزة الرقمي')

@push('styles')
<style>
    .gallery-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 30px;
    }
    .filter-bar {
        background: #fff;
        padding: 15px 20px;
        border-radius: 14px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 30px;
    }
    .filter-input {
        flex: 1;
        min-width: 220px;
        padding: 10px 15px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-family: inherit;
    }
    .scenarios-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }
    .scenario-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(0,0,0,0.05);
        transition: 0.3s;
        display: flex;
        flex-direction: column;
        border: 1px solid #e2e8f0;
    }
    .scenario-card:hover { transform: translateY(-5px); box-shadow: 0 12px 25px rgba(0,0,0,0.1); }
    .card-top {
        background: linear-gradient(135deg, #1e293b, #334155);
        color: #fff;
        padding: 20px;
    }
    .card-top h3 { font-size: 19px; margin-bottom: 6px; }
    .card-author { font-size: 13px; color: #94a3b8; }
    .card-body { padding: 20px; flex: 1; }
    .card-desc { color: #475569; font-size: 14px; margin-bottom: 18px; min-height: 42px; }
    .mini-stats {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        background: #f8fafc;
        padding: 12px;
        border-radius: 10px;
        margin-bottom: 15px;
        font-size: 13px;
    }
    .mini-stats div strong { display: block; color: #0f172a; font-size: 15px; }
    .card-footer {
        padding: 15px 20px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }
    .btn-vote {
        background: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
        padding: 8px 14px;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
    }
    .btn-vote:hover, .btn-vote.voted {
        background: #0284c7;
        color: #fff;
    }
    @media (max-width: 992px) { .scenarios-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 600px) { .scenarios-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<div class="container">
    <div class="gallery-header">
        <div>
            <h2 style="font-weight: 800; color: #0f172a;">🏛️ معرض سيناريوهات إعادة الإعمار</h2>
            <p style="color: #64748b;">استعرض تصاميم المهندسين والسكان وصوّت للمخطط الأنسب</p>
        </div>
        <a href="{{ route('scenarios.create') }}" class="btn btn-primary">+ صمّم سيناريو جديد</a>
    </div>

    <!-- شريط البحث والترتيب -->
    <form method="GET" action="{{ route('scenarios.index') }}" class="filter-bar">
        <input type="text" name="search" value="{{ request('search') }}" class="filter-input" placeholder="ابحث باسم السيناريو أو الحي...">
        <select name="sort" class="filter-input" style="max-width: 220px;">
            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>الأحدث نشراً</option>
            <option value="votes" {{ request('sort') == 'votes' ? 'selected' : '' }}>الأعلى تصويتاً 👍</option>
            <option value="cost" {{ request('sort') == 'cost' ? 'selected' : '' }}>الأقل تكلفة 💰</option>
        </select>
        <button type="submit" class="btn btn-dark">تصفية النتائج</button>
    </form>

    <!-- شبكة البطاقات -->
    <div class="scenarios-grid">
        @forelse($scenarios as $scenario)
        <div class="scenario-card">
            <div class="card-top">
                <h3>{{ $scenario->title }}</h3>
                <div class="card-author">بواسطة: {{ $scenario->user->name ?? 'مخطط' }}</div>
            </div>
            <div class="card-body">
                <p class="card-desc">{{ Str::limit($scenario->description, 80) ?: 'مخطط هندسي متكامل لإعادة الإعمار.' }}</p>
                <div class="mini-stats">
                    <div>💰 التكلفة: <strong>${{ number_format($scenario->total_cost) }}</strong></div>
                    <div>⏳ المدة: <strong>{{ $scenario->total_duration }} شهر</strong></div>
                    <div>👥 المستفيدون: <strong>{{ number_format($scenario->total_beneficiaries) }}</strong></div>
                    <div>🌳 الخضرة: <strong>{{ $scenario->green_percentage }}%</strong></div>
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('scenarios.show', $scenario->id) }}" class="btn btn-dark" style="padding: 8px 14px;">التفاصيل و PDF</a>
                
                <form action="{{ route('scenarios.vote', $scenario->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-vote">
                        👍 صوّت ({{ $scenario->votes_count ?? 0 }})
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div style="grid-column: 1 / -1; text-align: center; padding: 50px; background: #fff; border-radius: 16px;">
            <h3>لا توجد سيناريوهات منشورة حتى الآن</h3>
            <p style="color: #64748b; margin: 10px 0 20px;">كوني أول من يبني مخطط إعمار للحي!</p>
            <a href="{{ route('scenarios.create') }}" class="btn btn-primary">ابدأ التصميم الآن</a>
        </div>
        @endforelse
    </div>
</div>
@endsection
