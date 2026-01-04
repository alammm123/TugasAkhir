@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800 fw-bold">Buat Aduan Baru</h1>
                <a href="/complaint" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Formulir Pengaduan</h6>
                </div>
                <div class="card-body p-4">
                    <form action="/complaint" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label fw-bold">Judul Laporan</label>
                            <input type="text" name="title" id="title"
                                class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}"
                                placeholder="Contoh: Lampu Jalan Mati di RT 05" required>
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="content" class="form-label fw-bold">Isi Laporan</label>
                            <textarea name="content" id="content" rows="6"
                                class="form-control @error('content') is-invalid @enderror"
                                placeholder="Jelaskan detail permasalahan secara rinci..."
                                required>{{ old('content') }}</textarea>
                            @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="photo_proof" class="form-label fw-bold">Bukti Foto (Opsional)</label>
                            <input type="file" name="photo_proof" id="photo_proof"
                                class="form-control @error('photo_proof') is-invalid @enderror" accept="image/*">
                            <div class="form-text">Format: JPG, PNG, JPEG. Maksimal 2MB.</div>
                            @error('photo_proof') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="/complaint" class="btn btn-light me-md-2">Batal</a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-paper-plane me-2"></i> Kirim Aduan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection