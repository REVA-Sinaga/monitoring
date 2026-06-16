@extends('layouts.app')
@section('title', 'Profil')
@section('page-title', 'Profil Saya')
@section('content')
    <x-alert />
    <div class="row g-4">
        <div class="col-lg-7">
            <form method="POST" enctype="multipart/form-data" action="{{ route(auth()->user()->role . '.profil.update') }}" class="card content-card">
                <div class="card-header bg-white">
                    <strong>Edit Profil</strong>
                </div>
                <div class="card-body row g-3">
                    @csrf
                    @method('PUT')
                    @foreach (['name' => 'Nama', 'email' => 'Email', 'no_telepon' => 'No. Telepon', 'jabatan' => 'Jabatan'] as $name => $label)
                        <div class="col-md-6">
                            <label class="form-label">{{ $label }}</label>
                            <input class="form-control" name="{{ $name }}" value="{{ old($name, $user->$name) }}"
                                @if (in_array($name, ['name', 'email'])) required @endif>
                        </div>
                    @endforeach
                    <div class="col-12">
                        <label class="form-label">Foto Profil</label>
                        <input type="file" name="foto_profile" class="form-control" accept=".jpg,.jpeg,.png">
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <button class="btn btn-primary">Simpan Profil</button>
                </div>
            </form>
        </div>
        <div class="col-lg-5">
            <form method="POST" action="{{ route(auth()->user()->role . '.profil.password') }}" class="card content-card">
                <div class="card-header bg-white">
                    <strong>Ganti Password</strong>
                </div>
                <div class="card-body">
                    @csrf
                    @method('PUT')<label class="form-label">Password Lama</label>
                    <input type="password" name="password_lama" class="form-control mb-3" required>
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-control mb-3" required>
                    <label class="form-label">Konfirmasi</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <div class="card-footer bg-white">
                    <button class="btn btn-warning">Ubah Password</button>
                </div>
            </form>
        </div>
    </div>
@endsection

