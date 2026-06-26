@extends('layouts.app')
@section('title', 'Kelola User')
@section('page-title', 'Kelola User')
@section('content')
    <x-alert />
    <div class="d-flex justify-content-between mb-3">
        <form>
            <select name="role" class="form-select" onchange="this.form.submit()">
                <option value="">Semua role</option>
                @foreach (['admin', 'pimpinan', 'petugas'] as $role)
                    <option value="{{ $role }}" @selected(request('role') === $role)>{{ ucfirst($role) }}</option>
                @endforeach
            </select>
            
        </form>
        <a class="btn btn-primary" href="{{ route('admin.users.create') }}">Tambah User
        </a>
    </div>
    <div class="card content-card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Telepon</th>
                        <th>Jabatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge text-bg-primary">{{ ucfirst($user->role) }}</span></td>
                            <td>{{ $user->no_telepon }}</td>
                            <td>{{ $user->jabatan }}</td>
                            <td class="text-nowrap">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.users.edit', $user) }}">Edit
                                </a>
                                <form class="d-inline" method="POST" action="{{ route('admin.users.reset-password', $user) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-warning">Reset</button>
                                </form>
                                @if (auth()->id() !== $user->id)
                                    <form class="d-inline" method="POST" action="{{ route('admin.users.destroy', $user) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Hapus user?')" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                @endif</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $users->links() }}
        </div>
    </div>
@endsection

