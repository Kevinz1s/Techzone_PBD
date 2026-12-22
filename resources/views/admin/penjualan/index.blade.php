
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Penjualan</h3>
        <a href="{{ route('admin.penjualan.create') }}" class="btn btn-primary">
            Buat Penjualan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Kasir</th>
                        <th>Margin</th>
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
                            <td>{{ $item->created_at }}</td>
                            <td>{{ $item->user->username ?? '-' }}</td>
                            <td>{{ $item->margin->persen ?? '-' }}%</td>
                            <td>Rp {{ number_format($item->subtotal_nilai, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($item->ppn, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($item->total_nilai, 0, ',', '.') }}</td>
                            <td>
                                @if($item->status == 1)
                                    <span class="badge bg-success">Selesai</span>
                                @else
                                    <span class="badge bg-warning text-dark">Belum Selesai</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.penjualan.show', $item->idpenjualan) }}"
                                   class="btn btn-sm btn-info">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">
                                Belum ada transaksi penjualan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
