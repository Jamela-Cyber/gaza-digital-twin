@extends('layouts.app')

@include('admin.styles')

@section('content')
<div class="container admin">
<h1>{{ $facility->exists ? 'تعديل مرفق' : 'إضافة مرفق' }}</h1>

@if ($errors->any())
    <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
@endif

<form method="POST" action="{{ $facility->exists ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}">
    @csrf
    @if ($facility->exists) @method('PUT') @endif

    <label>الاسم <input name="name" value="{{ old('name', $facility->name) }}" required></label>
    <label>النوع
        <select name="type" required>
            @foreach ($types as $value => $label)
                <option value="{{ $value }}" @selected(old('type', $facility->type) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    @php
        $icons = ['🏢' => 'سكن', '🏫' => 'مدرسة', '🏥' => 'عيادة / مستشفى', '🌳' => 'مساحة خضراء', '🏪' => 'سوق', '🗑️' => 'مكب نفايات'];
        $current = old('icon', $facility->icon);
    @endphp
    <label>الأيقونة
        <select name="icon" required>
            <option value="">اختاري أيقونة</option>
            @foreach ($icons as $icon => $label)
                <option value="{{ $icon }}" @selected($current === $icon)>{{ $icon }} {{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label>التكلفة <input type="number" step="0.01" min="0" name="cost" value="{{ old('cost', $facility->cost) }}" required></label>
    <label>المدة بالأشهر <input type="number" min="0" name="duration_months" value="{{ old('duration_months', $facility->duration_months) }}" required></label>
    <label>السعة <input type="number" min="0" name="capacity" value="{{ old('capacity', $facility->capacity) }}" required></label>

    <button type="submit" class="btn btn-primary">حفظ المرفق</button>
    <a href="{{ route('admin.facilities.index') }}">إلغاء</a>
</form>
</div>
@endsection
