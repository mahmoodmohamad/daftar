@extends('layouts.app')

@section('title', 'تقديم جديد')

@section('content')
    <x-page-header title="تقديم جديد" />
    <x-card>@include('applications._form')</x-card>
@endsection
