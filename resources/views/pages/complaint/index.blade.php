@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800 fw-bold">Aduan Saya</h1>
        <a href="/complaint/create" class="btn btn-primary px-4 shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50 me-2"></i> Buat Aduan
        </a>
    </div>

    @if ($complaints->isEmpty())
        <div class="text-center py-5">
            <div class="mb-3">
                <i class="fas fa-clipboard-list fa-4x text-gray-300"></i>
            </div>
            <h5 class="fw-bold text-gray-600">Belum ada aduan</h5>
            <p class="text-muted">Anda belum mengirimkan aduan apapun.</p>
            <a href="/complaint/create" class="btn btn-outline-primary mt-2">Buat Sekarang</a>
        </div>
    @else
        <div class="row g-4">
            @foreach ($complaints as $item)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm hover-card">
                        <div
                            class="card-header bg-white border-bottom-0 pt-4 pb-0 d-flex justify-content-between align-items-start">
                            <span class="badge 
                                            @if($item->status == 'new') bg-secondary 
                                            @elseif($item->status == 'processing') bg-warning text-dark 
                                            @elseif($item->status == 'complated') bg-success 
                                            @else bg-danger @endif 
                                            rounded-pill px-3">
                                {{ ucfirst($item->status) }}
                            </span>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($item->report_date)->format('d M Y') }}</small>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-dark mb-2">{{ Str::limit($item->title, 50) }}</h5>
                            <p class="card-text text-muted mb-3" style="font-size: 0.95rem;">
                                {{ Str::limit($item->content, 100) }}
                            </p>
                            @if($item->photo_proof)
                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $item->photo_proof) }}" class="img-fluid rounded border"
                                        alt="Bukti Foto" style="max-height: 150px; width: 100%; object-fit: cover;">
                                </div>
                            @endif
                        </div>
                        <div class="card-footer bg-white border-top-0 pb-4 d-flex justify-content-between">
                            <a href="{{ url('/complaint/' . $item->id . '/edit') }}" class="btn btn-sm btn-outline-warning w-45">
                                <i class="fas fa-edit me-1"></i> Edit
                            </a>
                            <button type="button" class="btn btn-sm btn-outline-danger w-45" data-bs-toggle="modal"
                                data-bs-target="#confirmationDelete-{{ $item->id }}">
                                <i class="fas fa-trash me-1"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
                @include('pages.complaint.confirmation-delete')
            @endforeach
        </div>

        <div class="mt-4">
            {{ $complaints->links() }}
        </div>
    @endif
@endsection

@section('scripts')
    <style>
        .hover-card {
            transition: transform 0.2s ease-in-out;
        }

        .hover-card:hover {
            transform: translateY(-5px);
        }

        .w-45 {
            width: 48%;
        }
    </style>
@endsection