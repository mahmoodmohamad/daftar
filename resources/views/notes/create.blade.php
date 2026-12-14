@extends('layouts.app')

@section('title', 'ملاحظة جديدة')

@section('content')
    <x-page-header title="ملاحظة جديدة" />
    <x-card>@include('notes._form')</x-card>
@endsection
