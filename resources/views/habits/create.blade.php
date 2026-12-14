@extends('layouts.app')

@section('title', 'عادة جديدة')

@section('content')
    <x-page-header title="عادة جديدة" />
    <x-card>@include('habits._form')</x-card>
@endsection
