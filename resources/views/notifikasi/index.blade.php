@extends('layouts.app')
@section('title', 'Notifikasi')
@section('page-title', 'Notifikasi')
@section('content')
    <x-alert />
    <div id="notificationLoading" class="text-center d-none mb-3">
        <span class="spinner-border spinner-border-sm"></span> Memproses...
    </div>
    <div class="d-flex gap-2 justify-content-end mb-3">
        <form class="notification-ajax-form" method="POST" action="{{ route(auth()->user()->role . '.notifikasi.dibaca-semua') }}">
            @csrf
            @method('PATCH')
            <button class="btn btn-primary">Tandai Semua Dibaca</button>
        </form>
        <form method="POST" action="{{ route(auth()->user()->role . '.notifikasi.hapus-semua') }}">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" onclick="return confirm('Hapus semua notifikasi?')">Hapus Semua</button>
        </form>
    </div>
    <div class="card content-card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Pesan</th>
                        <th>Tipe</th>
                        <th>Waktu</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notifikasis as $item)
                        <tr class="{{ $item->is_dibaca ? '' : 'table-info' }}">
                            <td>{{ $item->judul }}</td>
                            <td>{{ $item->pesan }}</td>
                            <td>
                                <span class="badge text-bg-secondary">{{ str($item->tipe)->replace('_', ' ')->title() }}</span></td>
                            <td>{{ $item->created_at->diffForHumans() }}</td>
                            <td>{{ $item->is_dibaca ? 'Dibaca' : 'Belum' }}</td>
                            <td class="text-nowrap">
                                @if (!$item->is_dibaca)
                                    <form class="d-inline notification-ajax-form" method="POST"
                                        action="{{ route(auth()->user()->role . '.notifikasi.dibaca', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-primary">Baca</button>
                                    </form>
                                @endif
                                <form class="d-inline" method="POST" action="{{ route(auth()->user()->role . '.notifikasi.destroy', $item) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <x-empty-state judul="Tidak ada notifikasi" /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">{{ $notifikasis->links() }}
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $('.notification-ajax-form').on('submit', function(e) {
            e.preventDefault();
            const form = $(this);
            $('#notificationLoading').removeClass('d-none');
            $.ajax({
                url: form.attr('action'),
                method: 'POST',
                data: form.serialize(),
                headers: {
                    Accept: 'application/json'
                }
            }).done(() => window.location.reload()).fail(() => alert('Aksi notifikasi gagal.')).always(() => $('#notificationLoading').addClass(
                'd-none'));
        });
    </script>
@endpush

