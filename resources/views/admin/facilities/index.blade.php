@extends('layouts.app')

@include('admin.styles')

@section('content')
<div class="container admin">
<h1>إدارة المرافق</h1>
@if (session('success')) <p role="status">{{ session('success') }}</p> @endif
@if (session('error')) <p role="alert">{{ session('error') }}</p> @endif
<a href="{{ route('admin.facilities.create') }}" class="btn btn-primary">إضافة مرفق</a>
<a href="{{ route('admin.scenarios.index') }}">إدارة السيناريوهات</a>

<table>
    <tr><th>الأيقونة</th><th>الاسم</th><th>النوع</th><th>التكلفة</th><th>المدة (شهر)</th><th>السعة</th><th>إجراءات</th></tr>
    @forelse ($facilities as $facility)
        <tr>
            <td>{{ $facility->icon }}</td>
            <td>{{ $facility->name }}</td>
            <td>{{ $types[$facility->type] ?? $facility->type }}</td>
            <td>{{ number_format($facility->cost, 2) }}</td>
            <td>{{ $facility->duration_months }}</td>
            <td>{{ $facility->capacity }}</td>
            <td>
                <a href="{{ route('admin.facilities.edit', $facility) }}">تعديل</a>
                <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" onsubmit="return confirm('حذف هذا المرفق؟')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">حذف</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7">لا توجد مرافق بعد. أضيفي أول مرفق.</td></tr>
    @endforelse
</table>
{{ $facilities->links() }}
</div>
@endsection
