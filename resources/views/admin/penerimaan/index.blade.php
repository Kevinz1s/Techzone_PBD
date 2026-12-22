
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Penerimaan</h3>
        <a href="{{ route('admin.penerimaan.create') }}" class="btn btn-primary">
            Buat Penerimaan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Pengadaan</th>
                        <th>Vendor</th>
                        <th>Petugas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penerimaan as $item)
                        <tr>
                            <td>{{ $item->idpenerimaan }}</td>
                            <td>{{ $item->created_at }}</td>
                            <td>{{ $item->idpengadaan }}</td>
                            <td>{{ $item->pengadaan->vendor->nama_vendor ?? '-' }}</td>
                            <td>{{ $item->user->username ?? '-' }}</td>
                            <td>
                                @if($item->status == '1')
                                    <span class="badge bg-success">Selesai</span>
                                @else
                                    <span class="badge bg-warning text-dark">Belum Selesai</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.penerimaan.show', $item->idpenerimaan) }}"
                                   class="btn btn-sm btn-info">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data penerimaan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
