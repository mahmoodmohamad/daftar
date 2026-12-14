@extends('layouts.app')

@section('title', 'تعديل تصنيف')

@section('content')
    <x-page-header title="تعديل تصنيف" :subtitle="$category->name" />
    <x-card>@include('categories._form')</x-card>
@endsection
