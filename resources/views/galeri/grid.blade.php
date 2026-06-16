<div class="row g-4">
    @forelse($fotos as $foto)
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card content-card h-100">
                <img src="{{ asset('storage/' . $foto->foto_path) }}" class="card-img-top" style="height:200px;object-fit:cover"
                    alt="{{ $foto->kegiatan->nama_kegiatan }}">
                <div class="card-body">
                    <h6>{{ $foto->kegiatan->nama_kegiatan }}</h6>
                    <small class="text-muted">{{ $foto->petugas?->name }} | {{ $foto->tanggal_laporan->translatedFormat('d F Y') }}</small>
                    @if ($foto->is_featured)
                        <span class="badge text-bg-warning d-block mt-2">Utama</span>
                    @endif
                </div>
                @if (auth()->user()->role === 'admin')
                    <div class="card-footer bg-white d-flex gap-2">
                        <form method="POST" action="{{ route('admin.galeri.featured', $foto) }}">
                            @csrf
                            @method('PATCH')<button class="btn btn-sm btn-warning">Utama</button>
                        </form>
                        <form method="POST" action="{{ route('admin.galeri.destroy', $foto) }}">
                            @csrf
                            @method('DELETE')<button class="btn btn-sm btn-danger" onclick="return confirm('Hapus foto?')">Hapus</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="col-12">
            <x-empty-state judul="Belum ada foto" />
        </div>
    @endforelse
</div>
<div class="mt-4">{{ $fotos->links() }}</div>

