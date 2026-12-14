@extends('layouts.app')

@section('title', 'تعديل طلب')

@section('content')
    <x-page-header title="تعديل طلب" :subtitle="$item->title" />
    <x-card>@include('household._form')</x-card>

    @if ($item->isOpen() && $item->estimated_amount && ! $item->expense)
        <form method="POST" action="{{ route('household.convert', $item) }}" class="mt-4">
            @csrf
            <button type="submit" class="btn-primary w-full">حوّله لمصروف بنفس المبلغ والتصنيف</button>
        </form>
    @endif

    <form method="POST" action="{{ route('household.destroy', $item) }}" class="mt-4"
          onsubmit="return confirm('حذف الطلب؟')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-danger">حذف الطلب</button>
    </form>
@endsection
