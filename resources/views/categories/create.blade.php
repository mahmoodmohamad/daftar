@extends('layouts.app')

@section('title', 'تصنيف جديد')

@section('content')
    <x-page-header title="تصنيف جديد" />
    <x-card>@include('categories._form')</x-card>
@endsection
