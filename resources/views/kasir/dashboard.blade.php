
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="mb-4">
        <h1>Dashboard Kasir</h1>
        <p>Selamat datang, {{ Auth::user()->username }}!</p>
        <span class="badge bg-primary">Kasir</span>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6>Total Transaksi</h6>
                    <h3>{{ $totalTransaksi }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6>Transaksi Proses</h6>
                    <h3>{{ $transaksiProses }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6>Transaksi Selesai</h6>
                    <h3>{{ $transaksiSelesai }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6>Total Pendapatan</h6>
                    <h5>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Riwayat Penjualan Saya</h4>

        <a href="{{ route('kasir.penjualan.create') }}" class="btn btn-primary">
            Buat Penjualan
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>Subtotal</th>
                            <th>PPN</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($penjualan as $item)
                            <tr>
                                <td>{{ $item->idpenjualan }}</td>
                                <td>{{ $item->created_at ?? '-' }}</td>
                                <td>Rp {{ number_format($item->subtotal_nilai, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item->ppn, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item->total_nilai, 0, ',', '.') }}</td>
                                <td>
                                    @if($item->status == 1)
                                        <span class="badge bg-success">Selesai</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Proses</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('kasir.penjualan.show', $item->idpenjualan) }}"
                                       class="btn btn-sm btn-info">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada transaksi penjualan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
