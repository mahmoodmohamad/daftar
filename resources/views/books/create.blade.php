@extends('layouts.app')

@section('title', 'كتاب جديد')

@section('content')
    <x-page-header title="كتاب جديد" />
    <x-card>@include('books._form')</x-card>
@endsection
