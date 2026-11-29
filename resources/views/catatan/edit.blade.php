@extends('layouts.app')

@section('title', 'Edit Catatan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Edit Catatan</div>
            <div class="card-body">
                <form method="POST" action="{{ route('catatan.update', $catatan) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul</label>
                        <input type="text" name="judul" id="judul" class="form-control @error('judul') is-invalid @enderror"
                               value="{{ old('judul', $catatan->judul) }}" required>
                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="isi" class="form-label">Isi Catatan</label>
                        <textarea name="isi" id="isi" class="form-control @error('isi') is-invalid @enderror" rows="5" required>{{ old('isi', $catatan->isi) }}</textarea>
                        @error('isi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    @if ($catatan->attachment_path)
                        <div class="mb-3">
                            <a href="{{ route('catatan.attachment', $catatan) }}" class="d-inline-block mb-2">
                                Lampiran saat ini: {{ $catatan->attachment_name }}
                            </a>
                            <label class="d-flex align-items-center gap-2">
                                <input type="checkbox" name="hapus_lampiran" value="1">
                                <span>Hapus lampiran saat menyimpan</span>
                            </label>
                        </div>
                    @endif
                    <div class="mb-3">
                        <label for="lampiran" class="form-label">Ganti/tambah lampiran (opsional)</label>
                        <input type="file" name="lampiran" id="lampiran"
                               class="form-control @error('lampiran') is-invalid @enderror"
                               accept=".pdf,.jpg,.jpeg,.png,.webp">
                        <div class="form-text">PDF atau gambar, maksimal 5 MB.</div>
                        @error('lampiran')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                    <a href="{{ route('catatan.index') }}" class="mt-2 d-block text-center">&larr; Kembali ke Daftar</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
