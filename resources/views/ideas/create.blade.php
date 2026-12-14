@extends('layouts.app')

@section('title', 'فكرة جديدة')

@section('content')
    <x-page-header title="فكرة جديدة" />
    <x-card>@include('ideas._form')</x-card>
@endsection
