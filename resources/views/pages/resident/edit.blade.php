@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
     <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Ubah Penduduk</h1>
    </div>

    <div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8"> <div class="card shadow-sm">
                <div class="card-body">
                    <form action="/resident/{{ $resident->id }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="nik" class="form-label fw-bold">NIK</label>
                            <input type="number" name="nik" id="nik" class="form-control @error('nik') is-invalid @enderror" value="{{ old('nik', $resident->nik) }}" placeholder="Contoh: 3201..." required>
                            @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $resident->nama) }}" placeholder="Masukkan nama" required>
                            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                                <option value="" selected disabled>-- Pilih Jenis Kelamin --</option>
                                <option value="L" {{ old('jenis_kelamin', $resident->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin', $resident->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('jenis_kelamin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tempat_lahir" class="form-label fw-bold">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $resident->tempat_lahir) }}" placeholder="Kota Lahir" required>
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_lahir" class="form-label fw-bold">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $resident->tanggal_lahir) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label fw-bold">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3" placeholder="Jl. Nama Jalan, RT/RW, Desa/Kelurahan">{{ old('alamat', $resident->alamat) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="agama" class="form-label fw-bold">Agama</label>
                            <select name="agama" class="form-select">
                                @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha', 'Khonghucu'] as $agm)
                                    <option value="{{ $agm }}" {{ old('agama', $resident->agama) == $agm ? 'selected' : '' }}>{{ $agm }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Status Perkawinan</label>
                            <select name="status_perkawinan" class="form-select" required>
                                <option value="Belum Kawin" {{ old('status_perkawinan', $resident->status_perkawinan) == 'Belum Kawin' ? 'selected' : '' }}>Belum Kawin</option>
                                <option value="Kawin" {{ old('status_perkawinan', $resident->status_perkawinan) == 'Kawin' ? 'selected' : '' }}>Kawin</option>
                                <option value="Cerai Hidup" {{ old('status_perkawinan', $resident->status_perkawinan) == 'Cerai Hidup' ? 'selected' : '' }}>Cerai Hidup</option>
                                <option value="Cerai Mati" {{ old('status_perkawinan', $resident->status_perkawinan) == 'Cerai Mati' ? 'selected' : '' }}>Cerai Mati</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="pekerjaan" class="form-label fw-bold">Pekerjaan</label>
                            <input type="text" name="pekerjaan" class="form-control" value="{{ old('pekerjaan', $resident->pekerjaan) }}" placeholder="Contoh: Karyawan Swasta">
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-bold">Nomor Telepon/WA</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $resident->phone) }}" placeholder="08xxxxxx">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Status Hubungan Dalam Keluarga</label>
                            <select name="status_keluarga" class="form-select" required>
                                <option value="Kepala Keluarga" {{ old('status_keluarga', $resident->status_keluarga) == 'Kepala Keluarga' ? 'selected' : '' }}>Kepala Keluarga</option>
                                <option value="Istri" {{ old('status_keluarga', $resident->status_keluarga) == 'Istri' ? 'selected' : '' }}>Istri</option>
                                <option value="Anak" {{ old('status_keluarga', $resident->status_keluarga) == 'Anak' ? 'selected' : '' }}>Anak</option>
                                <option value="Lainnya" {{ old('status_keluarga', $resident->status_keluarga) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>

                        <hr>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                            <a href="/resident" class="btn btn-light">Batal & Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection