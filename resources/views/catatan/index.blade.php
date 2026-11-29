@extends('layouts.app')

@section('title', 'Daftar Catatan')

@section('content')
<div class="d-flex flex-column flex-sm-row align-items-sm-end justify-content-between gap-3 mb-4">
    <div>
        <p class="mb-1 text-uppercase small fw-semibold text-primary">Ruang belajarmu</p>
        <h1 class="h2 mb-1 fw-bold">{{ ($filters['tab'] ?? 'active') === 'archived' ? 'Arsip catatan' : 'Catatan kuliah' }}</h1>
        <p class="mb-0 text-muted">Simpan rangkuman, ide, dan hal penting yang ingin kamu ingat.</p>
    </div>
    <div class="d-grid d-sm-block">
        @if (($filters['tab'] ?? 'active') === 'active')
            <a href="{{ route('catatan.create') }}" class="btn btn-primary px-4">+ Tulis catatan</a>
        @endif
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('catatan.index', ['tab' => 'active']) }}"
       class="btn btn-sm {{ ($filters['tab'] ?? 'active') === 'active' ? 'btn-primary' : 'btn-outline-secondary' }}">
        Catatan aktif <span class="badge text-bg-light ms-1">{{ $activeCount }}</span>
    </a>
    <a href="{{ route('catatan.index', ['tab' => 'archived']) }}"
       class="btn btn-sm {{ ($filters['tab'] ?? 'active') === 'archived' ? 'btn-primary' : 'btn-outline-secondary' }}">
        Arsip <span class="badge text-bg-light ms-1">{{ $archivedCount }}</span>
    </a>
</div>

<section class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('catatan.index') }}" method="GET" class="row g-2 align-items-end">
            <input type="hidden" name="tab" value="{{ $filters['tab'] ?? 'active' }}">
            <div class="col-12 col-md-5">
                <label for="q" class="form-label small fw-semibold">Cari catatan</label>
                <input type="search" name="q" id="q" value="{{ $filters['q'] ?? '' }}"
                       class="form-control" placeholder="Cari judul atau isi...">
            </div>
            <div class="col-6 col-md-3">
                <label for="sort" class="form-label small fw-semibold">Urutkan berdasarkan</label>
                <select name="sort" id="sort" class="form-select">
                    <option value="created_at" @selected(($filters['sort'] ?? 'created_at') === 'created_at')>Tanggal dibuat</option>
                    <option value="updated_at" @selected(($filters['sort'] ?? '') === 'updated_at')>Terakhir diubah</option>
                    <option value="judul" @selected(($filters['sort'] ?? '') === 'judul')>Judul</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label for="direction" class="form-label small fw-semibold">Urutan</label>
                <select name="direction" id="direction" class="form-select">
                    <option value="desc" @selected(($filters['direction'] ?? 'desc') === 'desc')>Terbaru</option>
                    <option value="asc" @selected(($filters['direction'] ?? '') === 'asc')>Terlama/A–Z</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-grid">
                <button class="btn btn-outline-primary" type="submit">Terapkan</button>
            </div>
        </form>
        @if (($filters['q'] ?? '') !== '')
            <a href="{{ route('catatan.index', ['tab' => $filters['tab'] ?? 'active']) }}"
               class="small d-inline-block mt-2">Hapus pencarian</a>
        @endif
    </div>
</section>

@if (($filters['tab'] ?? 'active') === 'active')
    <section class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h2 class="h6 fw-bold">Impor atau ekspor catatan</h2>
            <p class="small text-muted mb-3">CSV harus memiliki kolom <code>judul</code> dan <code>isi</code>. Maksimal 500 baris dan 5 MB.</p>
            <div class="row g-3 align-items-end">
                <div class="col-12 col-lg-8">
                    <form action="{{ route('catatan.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="d-flex flex-column flex-sm-row gap-2">
                            <input type="file" name="file" accept=".csv,text/csv" required
                                   class="form-control @error('file') is-invalid @enderror" aria-label="Pilih file CSV">
                            <button type="submit" class="btn btn-outline-primary text-nowrap">Impor CSV</button>
                        </div>
                        @error('file')
                            <div class="small text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </form>
                </div>
                <div class="col-12 col-lg-4 text-lg-end">
                    <a href="{{ route('catatan.export', request()->query()) }}" class="btn btn-outline-success">Ekspor CSV</a>
                </div>
            </div>
        </div>
    </section>
@else
    <div class="mb-4 text-end">
        <a href="{{ route('catatan.export', request()->query()) }}" class="btn btn-outline-success">Ekspor arsip CSV</a>
    </div>
@endif

@if ($catatan->isNotEmpty())
    <div class="row g-3">
        @foreach($catatan as $item)
            <div class="col-12 col-md-6 col-xl-4">
                <article class="card note-card h-100">
                    <div class="card-body d-flex flex-column p-4">
                        <div class="mb-3 d-flex align-items-start justify-content-between gap-3">
                            <h2 class="h5 mb-0 fw-bold text-dark">{{ $item->judul }}</h2>
                            <span class="note-mark" aria-hidden="true">✦</span>
                        </div>
                        <div class="mb-3 small text-muted">
                            <span>Dibuat {{ $item->created_at->format('d M Y, H:i') }}</span>
                            @if ($item->updated_at->gt($item->created_at))
                                <span class="d-block mt-1">Diubah {{ $item->updated_at->format('d M Y, H:i') }}</span>
                            @endif
                        </div>
                        <p class="card-text note-preview flex-grow-1">{{ Str::limit($item->isi, 160) }}</p>
                        @if ($item->attachment_path)
                            <a href="{{ route('catatan.attachment', $item) }}" class="mb-3 small text-decoration-none">
                                📎 {{ $item->attachment_name }}
                            </a>
                        @endif
                        <div class="d-flex align-items-center gap-2 border-top pt-3">
                            @if (!$item->archived_at)
                                <form action="{{ route('catatan.archive', $item) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-secondary px-3">Arsipkan</button>
                                </form>
                            @else
                                <form action="{{ route('catatan.restore', $item) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-success px-3">Pulihkan</button>
                                </form>
                            @endif
                            <a href="{{ route('catatan.edit', $item) }}" class="btn btn-sm btn-outline-primary px-3">Edit</a>
                            <form action="{{ route('catatan.destroy', $item) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus catatan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger px-3">Hapus</button>
                            </form>
                        </div>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 mt-4">
        <p class="small text-muted mb-0">
            Menampilkan {{ $catatan->firstItem() }}–{{ $catatan->lastItem() }} dari {{ $catatan->total() }} catatan
        </p>
        {{ $catatan->onEachSide(1)->links('pagination::bootstrap-5') }}
    </div>
@else
    <section class="empty-notes text-center">
        <div class="empty-notes-icon mx-auto mb-3" aria-hidden="true">✎</div>
        @if (($filters['q'] ?? '') !== '')
            <h2 class="h4 fw-bold">Catatan tidak ditemukan</h2>
            <p class="empty-notes-description mx-auto mb-4 text-muted">Coba kata kunci lain atau hapus pencarian.</p>
            <a href="{{ route('catatan.index', ['tab' => $filters['tab'] ?? 'active']) }}" class="btn btn-outline-primary px-4">Reset pencarian</a>
        @elseif (($filters['tab'] ?? 'active') === 'archived')
            <h2 class="h4 fw-bold">Belum ada catatan di arsip</h2>
            <p class="empty-notes-description mx-auto mb-4 text-muted">Catatan yang kamu arsipkan akan muncul di sini.</p>
            <a href="{{ route('catatan.index') }}" class="btn btn-outline-primary px-4">Kembali ke catatan aktif</a>
        @else
            <h2 class="h4 fw-bold">Mulai kumpulkan ide-idemu</h2>
            <p class="empty-notes-description mx-auto mb-4 text-muted">
                Catatan kuliah, daftar bacaan, atau inspirasi tugas pertamamu bisa dimulai di sini.
            </p>
            <a href="{{ route('catatan.create') }}" class="btn btn-primary px-4">Buat catatan pertama</a>
        @endif
    </section>
@endif
@endsection