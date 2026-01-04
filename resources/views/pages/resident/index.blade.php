@extends('layouts.app')

@section('content')
    <!-- Page Heading -->
     <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data Penduduk</h1>
    <a href="/resident/create" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah
    </a>
</div>
<!-- Tables -->
 <div class="row">
    <div class="col">
        <div class="card shadow">
            <div class="card body">
                <table class="table table-responsive table-bordered table-hovered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>Tempat Tanggal Lahir</th>
                            <th>Alamat</th>
                            <th>Agama</th>
                            <th>Status</th>
                            <th>Pekerjaan</th>
                            <th>Telepon</th>
                            <th>Status Penduduk</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    @if (count($residents) < 1)
                        <tbody>
                            <td colspan="11">
                                <p class="pt-3 text-center">Tidak ada data</p>
                            </td>
                        </tbody>
                    @else
                        <tbody>
                            @foreach ($residents as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->nik }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->jenis_kelamin }}</td>
                                    <td>{{ $item->tempat_lahir }}, {{ $item->tanggal_lahir }}</td>
                                    <td>{{ $item->alamat }}</td>
                                    <td>{{ $item->agama }}</td>
                                    <td>{{ $item->status_perkawinan }}</td>
                                    <td>{{ $item->pekerjaan }}</td>
                                    <td>{{ $item->phone }}</td>
                                    <td>{{ $item->status_keluarga }}</td>
                                    <td>
                                        <div class="d-flex">
                                            <a href="{{ url('/resident/'.$item->id.'/edit') }}" class="d-inlinne-block mr-1 btn btn-sm btn-warning">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#confirmationDelete-{{ $item->id }}">
                                                <i class="fas fa-eraser"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @include('pages.resident.confirmation-delete')
                            @endforeach
                        </tbody>
                    @endif
                </table>
            </div>
        </div>

    </div>

 </div>
@endsection