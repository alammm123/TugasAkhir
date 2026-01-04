@extends('layouts.app')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800 fw-bold">Detail Pengaduan</h1>
                <a href="{{ route('admin.complaint.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>

            <div class="row g-4">
                <!-- Complaint Details -->
                <div class="col-md-8">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">Informasi Aduan</h6>
                            <span class="badge 
                                    @if($complaint->status == 'new') bg-secondary 
                                    @elseif($complaint->status == 'processing') bg-warning text-dark 
                                    @elseif($complaint->status == 'complated') bg-success 
                                    @else bg-danger @endif 
                                    px-3 py-2 rounded-pill">
                                {{ ucfirst($complaint->status) }}
                            </span>
                        </div>
                        <div class="card-body">
                            <h4 class="fw-bold mb-3">{{ $complaint->title }}</h4>
                            <div class="d-flex align-items-center mb-3">
                                <i class="far fa-calendar-alt text-muted me-2"></i>
                                <span class="text-muted small">Dilaporkan pada:
                                    {{ \Carbon\Carbon::parse($complaint->report_date)->format('d F Y, H:i') }}</span>
                            </div>
                            <div class="p-3 bg-light rounded-3 mb-4">
                                <p class="mb-0" style="white-space: pre-line;">{{ $complaint->content }}</p>
                            </div>

                            <h6 class="fw-bold text-muted mb-3">Bukti Foto</h6>
                            @if($complaint->photo_proof)
                                <img src="{{ asset('storage/' . $complaint->photo_proof) }}"
                                    class="img-fluid rounded border w-100" alt="Bukti Foto">
                            @else
                                <div class="alert alert-secondary">Tidak ada bukti foto yang dilampirkan.</div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar Actions & Info -->
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Data Pelapor</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="small text-muted fw-bold">Nama Lengkap</label>
                                <div class="fw-bold">{{ $complaint->resident->nama ?? 'Unknown' }}</div>
                            </div>
                            <div class="mb-3">
                                <label class="small text-muted fw-bold">NIK</label>
                                <div>{{ $complaint->resident->nik ?? '-' }}</div>
                            </div>
                            <div class="mb-3">
                                <label class="small text-muted fw-bold">Kontak</label>
                                <div>{{ $complaint->resident->phone ?? '-' }}</div>
                            </div>
                            <div class="mb-0">
                                <label class="small text-muted fw-bold">Alamat</label>
                                <div>{{ $complaint->resident->alamat ?? '-' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Aksi Admin</h6>
                        </div>
                        <div class="card-body">
                            <label class="form-label small fw-bold mb-3">Aksi Cepat</label>

                            @if($complaint->status == 'new')
                                <div class="d-grid gap-2 mb-3">
                                    <form action="{{ route('admin.complaint.updateStatus', $complaint->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="processing">
                                        <button class="btn btn-success w-100" type="submit">
                                            <i class="fas fa-check-circle me-2"></i> Setujui & Proses
                                        </button>
                                    </form>
                                </div>
                                <div class="d-grid gap-2 mb-3">
                                    <form action="{{ route('admin.complaint.updateStatus', $complaint->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="rejected">
                                        <button class="btn btn-danger w-100" type="submit">
                                            <i class="fas fa-times-circle me-2"></i> Tolak Aduan
                                        </button>
                                    </form>
                                </div>
                            @elseif($complaint->status == 'processing')
                                <div class="d-grid gap-2 mb-3">
                                    <form action="{{ route('admin.complaint.updateStatus', $complaint->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="complated">
                                        <button class="btn btn-primary w-100" type="submit">
                                            <i class="fas fa-check-double me-2"></i> Tandai Selesai
                                        </button>
                                    </form>
                                </div>
                            @endif

                            <hr>

                            <form action="{{ route('admin.complaint.updateStatus', $complaint->id) }}" method="POST"
                                class="mb-3">
                                @csrf
                                @method('PUT')
                                <label class="form-label small fw-bold">Ubah Status Manual</label>
                                <div class="input-group">
                                    <select name="status" class="form-select form-select-sm">
                                        <option value="new" {{ $complaint->status == 'new' ? 'selected' : '' }}>Baru</option>
                                        <option value="processing" {{ $complaint->status == 'processing' ? 'selected' : '' }}>
                                            Diproses</option>
                                        <option value="complated" {{ $complaint->status == 'complated' ? 'selected' : '' }}>
                                            Selesai</option>
                                        <option value="rejected" {{ $complaint->status == 'rejected' ? 'selected' : '' }}>
                                            Ditolak</option>
                                    </select>
                                    <button class="btn btn-sm btn-outline-primary" type="submit">Update</button>
                                </div>
                            </form>

                            <hr>

                            <button type="button" class="btn btn-outline-danger w-100 btn-sm" data-bs-toggle="modal"
                                data-bs-target="#deleteModal">
                                <i class="fas fa-trash me-2"></i> Hapus Aduan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-danger">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus aduan ini secara permanen? Data yang dihapus tidak dapat dikembalikan.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form action="{{ route('admin.complaint.destroy', $complaint->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection