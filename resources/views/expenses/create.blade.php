@extends('layouts.app')

@section('title', 'مصروف جديد')

@section('content')
    <x-page-header title="مصروف جديد" subtitle="كل مليم متسجل بيخلي الميزانية أصدق." />

    <x-card>
        @include('expenses._form')
    </x-card>
@endsection
