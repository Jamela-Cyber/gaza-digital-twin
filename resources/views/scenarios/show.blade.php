@extends('layouts.app')

@section('title', $scenario->title . ' - تفاصيل السيناريو')

@push('styles')
<style>
    .details-header {
        background: #fff;
        padding: 30px;
        border-radius: 18px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 25px;
    }
    .stats-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-bottom: 30px;
    }
    .stat-card {
        background: #fff;
        padding: 20px;
        border-radius: 14px;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        border-top: 4px solid #10b981;
    }
    .stat-card span { display: block; font-size: 13px; color: #64748b; margin-bottom: 5px; }
    .stat-card strong { font-size: 22px; color: #0f172a; }

    .view-layout {
        display: grid;
        grid-template-columns: 1.3fr 1fr;
        gap: 25px;
        align-items: start;
    }
    .box-panel {
        background: #fff;
        padding: 25px;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .readonly-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 8px;
        background: #e2e8f0;
        padding: 12px;
        border-radius: 14px;
    }
    .readonly-cell {
        aspect-ratio: 1 / 1;
        background: #f8fafc;
        border-radius: 8px;
        border: 1.5px solid #cbd5e1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 4px;
    }
    .readonly-cell.has-item { background: #fff; border-color: #0284c7; }
    .summary-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    .summary-table th, .summary-table td {
        padding: 12px;
        border-bottom: 1px solid #e2e8f0;
        text-align: right;
    }
    .summary-table th { background: #f8fafc; color: #334155; }

    @media (max-width: 900px) {
        .stats-row { grid-template-columns: repeat(2, 1fr); }
        .view-layout { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="container">
    @if(session('success'))
    <div style="background: #d4edda; color: #155724; padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; border: 1px solid #c3e6cb;">
        {{ session('success') }}
    </div>
    @endif
    <!-- رأس الصفحة وأزرار التصويت و PDF -->
    <div class="details-header">
        <div>
            <span style="background:#e0f2fe; color:#0369a1; padding:5px 12px; border-radius:20px; font-size:13px; font-weight:700;">
                مخطط إعمار معتمد للعرض
            </span>
            <h1 style="font-size: 28px; margin: 10px 0 5px;">{{ $scenario->title }}</h1>
            <p style="color: #64748b;">تصميم: <strong>{{ $scenario->user->name ?? 'مخطط' }}</strong> | {{ $scenario->description }}</p>
        </div>

        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <a href="{{ route('scenarios.pdf', $scenario->id) }}" class="btn btn-dark" style="padding: 12px 20px;">
                📄 تصدير التقرير (PDF)
            </a>
            <form action="{{ route('scenarios.vote', $scenario->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary" style="padding: 12px 20px;">
                    👍 صوّت لهذا المخطط ({{ $scenario->votes_count ?? 0 }})
                </button>
            </form>
        </div>
    </div>

    <!-- الإحصائيات الأربعة -->
    <div class="stats-row">
        <div class="stat-card"><span>💰 التكلفة الإجمالية</span><strong>${{ number_format($scenario->total_cost) }}</strong></div>
        <div class="stat-card" style="border-color:#3b82f6;"><span>⏳ المدة التقديرية</span><strong>{{ $scenario->total_duration }} شهر</strong></div>
        <div class="stat-card" style="border-color:#8b5cf6;"><span>👥 المستفيدون</span><strong>{{ number_format($scenario->total_beneficiaries) }}</strong></div>
        <div class="stat-card" style="border-color:#10b981;"><span>🌳 المساحات الخضراء</span><strong>{{ $scenario->green_percentage }}%</strong></div>
    </div>

    <!-- الشبكة للعرض فقط + جدول ملخص المرافق -->
    <div class="view-layout">
        <div class="box-panel">
            <h3 style="margin-bottom: 15px;">🗺️ المخطط الهندسي للحي (6×6)</h3>
            <div class="readonly-grid">
                @for($r = 0; $r < 6; $r++)
                    @for($c = 0; $c < 6; $c++)
                        @php
                            $cell = $scenario->cells->where('row_index', $r)->where('col_index', $c)->first();
                        @endphp
                        <div class="readonly-cell {{ $cell ? 'has-item' : '' }}">
                            @if($cell && $cell->facility)
                                <div style="font-size:22px;">{{ $cell->facility->icon }}</div>
                                <div style="font-size:10px; font-weight:700;">{{ $cell->facility->name }}</div>
                            @endif
                        </div>
                    @endfor
                @endfor
            </div>
        </div>

        <div class="box-panel">
            <h3>📊 ملخص المرافق المستخدمة</h3>
            <table class="summary-table">
                <thead>
                    <tr>
                        <th>المرفق</th>
                        <th>العدد</th>
                        <th>التكلفة الفرعية</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($summary as $item)
                    <tr>
                        <td>{{ $item['icon'] }} {{ $item['name'] }}</td>
                        <td><strong>{{ $item['count'] }}</strong></td>
                        <td>${{ number_format($item['subtotal']) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" style="text-align:center; color:#64748b;">لا توجد تفاصيل مرافق مسجلة</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
