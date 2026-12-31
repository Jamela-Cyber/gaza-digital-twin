@extends('layouts.app')

@include('admin.styles')

@section('content')
<div class="container admin">
    <h1>لوحة تحكم المشرف</h1>
    <a href="{{ route('admin.facilities.index') }}" class="btn btn-primary">إدارة المرافق</a>
    <a href="{{ route('admin.scenarios.index') }}" class="btn btn-dark">إدارة السيناريوهات</a>

    <table>
        <tr>@foreach ($stats as $label => $value) <th>{{ $label }}</th> @endforeach</tr>
        <tr>@foreach ($stats as $value) <td>{{ number_format($value) }}</td> @endforeach</tr>
    </table>

    <h2>الأعلى تصويتاً</h2>
    <table>
        <tr><th>العنوان</th><th>الأصوات</th></tr>
        @forelse ($topScenarios as $scenario)
            <tr><td>{{ $scenario->title }}</td><td>{{ $scenario->votes_count }}</td></tr>
        @empty
            <tr><td colspan="2">لا توجد سيناريوهات بعد.</td></tr>
        @endforelse
    </table>
</div>
@endsection
