@extends('layouts.app')

@section('title', 'تعديل فكرة')

@section('content')
    <x-page-header title="تعديل فكرة" :subtitle="$idea->title" />
    <x-card>@include('ideas._form')</x-card>

    <form method="POST" action="{{ route('ideas.destroy', $idea) }}" class="mt-4"
          onsubmit="return confirm('حذف الفكرة؟')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-danger">حذف الفكرة</button>
    </form>
@endsection
