<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'توأم غزة الرقمي')</title>
    
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f4f8;
            color: #1e293b;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        a { text-decoration: none; }
        
        /* شريط التنقل الفخم */
        .navbar {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            padding: 16px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .brand {
            color: #fff;
            font-size: 22px;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .brand-icon {
            background: #10b981;
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 20px;
        }
        .nav-links {
            display: flex;
            gap: 25px;
            list-style: none;
        }
        .nav-links a {
            color: #e2e8f0;
            font-weight: 600;
            font-size: 16px;
            transition: 0.3s;
        }
        .nav-links a:hover, .nav-links a.active {
            color: #34d399;
        }
        .nav-buttons {
            display: flex;
            gap: 12px;
            align-items: center;
        }
        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: 0.3s;
            border: none;
            display: inline-block;
        }
        .btn-outline {
            border: 1.5px solid #94a3b8;
            color: #fff;
            background: transparent;
        }
        .btn-outline:hover { background: rgba(255,255,255,0.1); }
        .btn-primary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #fff;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4); }
        .btn-dark { background: #1e293b; color: #fff; }
        .btn-dark:hover { background: #0f172a; }

        /* الحاوية الرئيسية */
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
        }
        main { flex: 1; padding: 40px 0; }

        /* الفوتر */
        footer {
            background: #0f172a;
            color: #94a3b8;
            text-align: center;
            padding: 25px;
            margin-top: auto;
        }
        footer strong { color: #fff; display: block; margin-bottom: 5px; font-size: 16px; }
    </style>
    @stack('styles')
</head>
<body>

    <nav class="navbar">
        <a href="{{ url('/') }}" class="brand">
            <span class="brand-icon">🏗️</span>
            <span>توأم غزة الرقمي</span>
        </a>

        <ul class="nav-links">
            <li><a href="{{ url('/') }}" class="active">الرئيسية</a></li>
            <li><a href="{{ route('scenarios.index') }}">معرض السيناريوهات</a></li>
            <li><a href="{{ route('scenarios.create') }}">صمّم سيناريو (2D)</a></li>
        </ul>

        <div class="nav-buttons">
            @guest
                <a href="{{ route('login') }}" class="btn btn-outline">تسجيل دخول</a>
                <a href="{{ route('register') }}" class="btn btn-primary">حساب جديد</a>
            @else
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">لوحة المشرف</a>
                @endif
                <span style="color:#fff; font-size:14px;">أهلاً، {{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn" style="background:#ef4444; color:#fff;">خروج</button>
                </form>
            @endguest
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer>
        <strong>منصة توأم غزة الرقمي (Gaza Digital Twin)</strong>
        <span>مشروع مساق برمجة الويب - الكلية الجامعية للعلوم التطبيقية (UCAS) © 2026</span>
    </footer>

    @stack('scripts')
</body>
</html>
