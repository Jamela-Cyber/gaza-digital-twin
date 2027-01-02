@extends('layouts.app')

@section('title', 'توأم غزة الرقمي - الرئيسية')

@push('styles')
<style>
    .hero-section {
        background: #fff;
        border-radius: 20px;
        padding: 50px;
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 40px;
        align-items: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.06);
        margin-bottom: 50px;
    }
    .badge {
        background: #d1fae5;
        color: #065f46;
        padding: 8px 16px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 14px;
        display: inline-block;
        margin-bottom: 20px;
    }
    .hero-title {
        font-size: 38px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.3;
        margin-bottom: 20px;
    }
    .hero-desc {
        font-size: 17px;
        color: #475569;
        margin-bottom: 30px;
    }
    .hero-actions { display: flex; gap: 15px; flex-wrap: wrap; }
    .hero-image-box {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0,0,0,0.12);
    }
    .hero-image-box img {
        width: 100%;
        height: 340px;
        object-fit: cover;
        display: block;
    }
    .image-caption {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(transparent, rgba(15,23,42,0.9));
        color: #fff;
        padding: 20px;
        font-weight: 600;
    }

    /* قسم المميزات */
    .section-title {
        text-align: center;
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 35px;
        color: #0f172a;
    }
    .features-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }
    .feature-card {
        background: #fff;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        transition: 0.3s;
        border-top: 4px solid #10b981;
    }
    .feature-card:hover { transform: translateY(-5px); }
    .feature-icon { font-size: 36px; margin-bottom: 15px; }
    .feature-card h3 { font-size: 20px; margin-bottom: 10px; color: #0f172a; }
    .feature-card p { color: #64748b; font-size: 15px; }

    @media (max-width: 768px) {
        .hero-section { grid-template-columns: 1fr; padding: 30px; }
        .features-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="container">
    <!-- القسم الترحيبي -->
    <section class="hero-section">
        <div>
            <span class="badge">🏗️ التخطيط التشاركي لإعادة الإعمار</span>
            <h1 class="hero-title">صمّم مستقبل أحياء غزة بذكاء هندسي ومالي</h1>
            <p class="hero-desc">
                منصة تفاعلية متكاملة تتيح للمهندسين والسكان تخطيط إعادة إعمار الأحياء عبر شبكة 2D ذكية، مع حساب التكاليف، عدد المستفيدين، ونسبة المساحات الخضراء وتطبيق القيود الهندسية لحظياً.
            </p>
            <div class="hero-actions">
                <a href="{{ route('scenarios.create') }}" class="btn btn-primary" style="padding:14px 28px; font-size:16px;">
                    ابدأ تصميم سيناريو الآن ←
                </a>
                <a href="{{ route('scenarios.index') }}" class="btn btn-dark" style="padding:14px 28px; font-size:16px;">
                    استعراض السيناريوهات
                </a>
            </div>
        </div>

        <div class="hero-image-box">
            <!-- صورة معمارية تعبيرية للتخطيط الحضري -->
            <img src="{{ asset('images/hero.jpg') }}" alt="التخطيط المعماري">
            <div class="image-caption">
                مخطط تفاعلي ذكي 6×6 لتوزيع المرافق السكنية والصحية والتعليمية
            </div>
        </div>
    </section>

    <!-- كيف تعمل المنصة -->
    <h2 class="section-title">كيف تعمل منصة توأم غزة الرقمي؟</h2>
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">🧩</div>
            <h3>تخطيط بالسحب والإفلات (2D)</h3>
            <p>اسحب الوحدات السكنية، المدارس، العيادات، والحدائق وأفلتها داخل شبكة الحي لبناء تصورك الكامل.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">⚡</div>
            <h3>حسابات وقيود ذكية فورية</h3>
            <p>يحسب النظام التكلفة الكلية ونسبة الخضرة لحظياً، ويمنع الأخطاء الهندسية مثل وضع مدرسة بجانب مكب نفايات.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📄</div>
            <h3>تصويت وتصدير PDF للمانحين</h3>
            <p>شارك مخططك ليصوّت له المجتمع، وحمّل تقريراً هندسياً ومالياً منسقاً بصيغة PDF لعرضه على الجهات المانحة.</p>
        </div>
    </div>
    <div class="container" style="margin: 40px auto;">
    <h2 style="text-align: center; margin-bottom: 25px; font-weight: 800;">
        🏆 أعلى 3 سيناريوهات تصويتاً
    </h2>

    @if(isset($topScenarios) && $topScenarios->count() > 0)
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px;">
            @foreach($topScenarios as $scenario)
                <div style="background: #fff; padding: 20px; border-radius: 14px; box-shadow: 0 4px 12px rgba(0,0,0,0.06); border-top: 4px solid #10b981;">
                    <h3 style="margin-bottom: 8px; font-size: 18px;">{{ $scenario->title }}</h3>
                    <p style="color: #64748b; font-size: 13px; margin-bottom: 12px;">
                        بواسطة: <strong>{{ $scenario->user->name ?? 'مخطط' }}</strong>
                    </p>
                    <p style="font-size: 14px; margin-bottom: 15px;">
                        👍 عدد الأصوات: <strong>{{ $scenario->votes_count ?? 0 }}</strong>
                    </p>
                    <a href="{{ route('scenarios.show', $scenario->id) }}" class="btn btn-primary" style="display: inline-block; padding: 8px 16px; font-size: 13px;">
                        عرض التفاصيل
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <p style="text-align: center; color: #64748b;">لا توجد سيناريوهات مضافة حالياً.</p>
    @endif
</div>
</div>
@endsection
