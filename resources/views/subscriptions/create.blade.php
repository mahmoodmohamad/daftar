@extends('layouts.app')

@section('title', 'اشتراك جديد')

@section('content')
    <x-page-header title="اشتراك جديد" />
    <x-card>@include('subscriptions._form')</x-card>
@endsection
