@extends('layouts.app')
@section('title', 'Tambah User')
@section('page-title', 'Tambah User')
@section('content')
    <x-alert />
    <form method="POST" action="{{ route('admin.users.store') }}" class="card content-card">
        <div class="card-body">
            @include('admin.users.form')
        </div>
    </form>
@endsection

