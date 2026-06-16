@extends('layouts.app')
@section('title', 'Edit User')
@section('page-title', 'Edit User')
@section('content')
    <x-alert />
    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="card content-card">
        <div class="card-body">
            @include('admin.users.form')
        </div>
    </form>
@endsection

