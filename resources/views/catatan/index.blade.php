@extends('layouts.app')

@section('title', 'Daftar Catatan')

@section('content')
<div class="d-flex flex-column flex-sm-row align-items-sm-end justify-content-between gap-3 mb-4">
    <div>
        <p class="mb-1 text-uppercase small fw-semibold text-primary">Ruang belajarmu</p>
        <h1 class="h2 mb-1 fw-bold">Catatan kuliah</h1>
        <p class="mb-0 text-muted">Simpan rangkuman, ide, dan hal penting yang ingin kamu ingat.</p>
    </div>
    <div class="d-grid d-sm-block">
        <a href="{{ route('catatan.create') }}" class="btn btn-primary px-4">+ Tulis catatan</a>
    </div>
</div>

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
                        <div class="d-flex align-items-center gap-2 border-top pt-3">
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
@else
    <section class="empty-notes text-center">
        <div class="empty-notes-icon mx-auto mb-3" aria-hidden="true">✎</div>
        <h2 class="h4 fw-bold">Mulai kumpulkan ide-idemu</h2>
        <p class="empty-notes-description mx-auto mb-4 text-muted">
            Catatan kuliah, daftar bacaan, atau inspirasi tugas pertamamu bisa dimulai di sini.
        </p>
        <a href="{{ route('catatan.create') }}" class="btn btn-primary px-4">Buat catatan pertama</a>
    </section>
@endif
@endsection