@extends('layouts.app')

@section('title', 'تذكير جديد')

@section('content')
    <x-page-header title="تذكير جديد" />
    <x-card>@include('reminders._form')</x-card>
@endsection
