@extends('layouts.app')

@section('title', 'طلب جديد')

@section('content')
    <x-page-header title="طلب بيت جديد" />
    <x-card>@include('household._form')</x-card>
@endsection
