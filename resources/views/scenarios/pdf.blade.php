<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تقرير سيناريو إعادة الإعمار - {{ $scenario->title }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            direction: rtl;
            text-align: right;
            color: #1e293b;
            padding: 20px;
        }
        .header {
            border-bottom: 3px solid #10b981;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .header h1 { margin: 0; color: #0f172a; font-size: 22px; }
        .header p { margin: 5px 0 0; color: #64748b; font-size: 13px; }
        .summary-boxes {
            width: 100%;
            margin-bottom: 25px;
            border-collapse: collapse;
        }
        .summary-boxes td {
            border: 1px solid #cbd5e1;
            padding: 12px;
            text-align: center;
            background-color: #f8fafc;
            width: 25%;
        }
        .summary-boxes strong { display: block; font-size: 16px; color: #059669; margin-top: 5px; }
        table.items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table.items-table th, table.items-table td {
            border: 1px solid #cbd5e1;
            padding: 10px;
            text-align: right;
        }
        table.items-table th {
            background-color: #0f172a;
            color: #ffffff;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>توأم غزة الرقمي (Gaza Digital Twin)</h1>
        <p>تقرير الجدوى الهندسية والمالية لمقترح إعادة الإعمار</p>
    </div>

    <h2>عنوان السيناريو: {{ $scenario->title }}</h2>
    <p><strong>إعداد المخطط:</strong> {{ $scenario->user->name ?? 'مستخدم المنصة' }} | <strong>عدد الأصوات المجتمعية:</strong> {{ $scenario->votes_count ?? 0 }} صوت</p>
    <p><strong>وصف المقترح:</strong> {{ $scenario->description ?: 'مخطط متكامل لإعادة إعمار وتأهيل الحي.' }}</p>

    <table class="summary-boxes">
        <tr>
            <td>التكلفة الكلية التقديرية<strong>${{ number_format($scenario->total_cost) }}</strong></td>
            <td>المدة الزمنية للتنفيذ<strong>{{ $scenario->total_duration }} شهر</strong></td>
            <td>إجمالي المستفيدين<strong>{{ number_format($scenario->total_beneficiaries) }} نسمة</strong></td>
            <td>نسبة المساحات الخضراء<strong>{{ $scenario->green_percentage }}%</strong></td>
        </tr>
    </table>

    <h3>تفاصيل المرافق والخدمات المدرجة في المخطط:</h3>
    <table class="items-table">
        <thead>
            <tr>
                <th>اسم المرفق</th>
                <th>العدد في المخطط</th>
                <th>التكلفة الإجمالية للمرفق</th>
            </tr>
        </thead>
        <tbody>
            @foreach($summary as $item)
            <tr>
                <td>{{ $item['name'] }}</td>
                <td>{{ $item['count'] }}</td>
                <td>${{ number_format($item['subtotal']) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        تم توليد هذا التقرير آلياً عبر منصة توأم غزة الرقمي - الكلية الجامعية للعلوم التطبيقية (UCAS)
    </div>

</body>
</html>
