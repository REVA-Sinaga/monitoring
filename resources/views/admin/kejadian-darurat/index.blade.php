@extends('layouts.app')
@section('title', 'Kejadian Darurat')
@section('page-title', 'Kejadian Darurat')
@section('content')
    <x-alert />
    @include('kejadian-darurat.table')
@endsection

