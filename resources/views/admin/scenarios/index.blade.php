@extends('layouts.app')

@include('admin.styles')

@section('content')
<div class="container admin">
<h1>إدارة السيناريوهات</h1>
@if (session('success')) <p role="status">{{ session('success') }}</p> @endif
<a href="{{ route('admin.facilities.index') }}">إدارة المرافق</a>

<table>
    <tr><th>العنوان</th><th>صاحب السيناريو</th><th>الوصف</th><th>التكلفة</th><th>الأصوات</th><th>إجراءات</th></tr>
    @forelse ($scenarios as $scenario)
        <tr>
            <td>{{ $scenario->title }}</td>
            <td>{{ $scenario->user?->name }}</td>
            <td>{{ \Illuminate\Support\Str::limit($scenario->description, 80) }}</td>
            <td>{{ number_format($scenario->total_cost, 2) }}</td>
            <td>{{ $scenario->votes_count }}</td>
            <td>
                <form method="POST" action="{{ route('admin.scenarios.destroy', $scenario) }}" onsubmit="return confirm('حذف هذا السيناريو؟')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">حذف</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6">لا توجد سيناريوهات بعد.</td></tr>
    @endforelse
</table>
{{ $scenarios->links() }}
</div>
@endsection
