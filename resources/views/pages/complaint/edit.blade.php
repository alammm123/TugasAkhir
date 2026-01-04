@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800 fw-bold">Edit Aduan</h1>
                <a href="/complaint" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Formulir Perubahan Pengaduan</h6>
                </div>
                <div class="card-body p-4">
                    <form action="/complaint/{{ $complaint->id }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="title" class="form-label fw-bold">Judul Laporan</label>
                            <input type="text" name="title" id="title"
                                class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title', $complaint->title) }}" required>
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="content" class="form-label fw-bold">Isi Laporan</label>
                            <textarea name="content" id="content" rows="6"
                                class="form-control @error('content') is-invalid @enderror"
                                required>{{ old('content', $complaint->content) }}</textarea>
                            @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="photo_proof" class="form-label fw-bold">Bukti Foto</label>
                            @if($complaint->photo_proof)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $complaint->photo_proof) }}" class="img-thumbnail"
                                        style="max-height: 200px" alt="Bukti Saat Ini">
                                    <div class="small text-muted fst-italic mt-1">Foto saat ini</div>
                                </div>
                            @endif
                            <input type="file" name="photo_proof" id="photo_proof"
                                class="form-control @error('photo_proof') is-invalid @enderror" accept="image/*">
                            <div class="form-text">Biarkan kosong jika tidak ingin mengubah foto.</div>
                            @error('photo_proof') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="/complaint" class="btn btn-light me-md-2">Batal</a>
                            <button type="submit" class="btn btn-warning px-4 text-white">
                                <i class="fas fa-save me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection