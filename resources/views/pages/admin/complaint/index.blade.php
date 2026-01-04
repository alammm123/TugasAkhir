@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800 fw-bold">Kelola Aduan Penduduk</h1>
    </div>

    <div class="card shadow border-0 mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="py-3">No</th>
                            <th class="py-3">Pelapor</th>
                            <th class="py-3">Judul & Isi</th>
                            <th class="py-3">Bukti</th>
                            <th class="py-3">Tanggal</th>
                            <th class="py-3">Status</th>
                            <th class="py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($complaints as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div><span class="fw-bold">{{ $item->resident->nama ?? 'Unknown' }}</span></div>
                                    <small class="text-muted">{{ $item->resident->nik ?? '-' }}</small>
                                </td>
                                <td style="max-width: 300px;">
                                    <div class="fw-bold text-primary">{{ $item->title }}</div>
                                    <div class="text-muted small text-truncate">{{ $item->content }}</div>
                                </td>
                                <td>
                                    @if($item->photo_proof)
                                        <a href="{{ asset('storage/' . $item->photo_proof) }}" target="_blank"
                                            class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-image"></i> Lihat
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>{{ $item->report_date }}</td>
                                <td>
                                    @if($item->status == 'new')
                                        <span class="badge bg-secondary">Baru</span>
                                    @elseif($item->status == 'processing')
                                        <span class="badge bg-warning text-dark">Diproses</span>
                                    @elseif($item->status == 'complated')
                                        <span class="badge bg-success">Selesai</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.complaint.show', $item->id) }}"
                                        class="btn btn-sm btn-outline-primary shadow-sm">
                                        <i class="fas fa-eye me-1"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">Belum ada data aduan masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $complaints->links() }}
            </div>
        </div>
    </div>
@endsection