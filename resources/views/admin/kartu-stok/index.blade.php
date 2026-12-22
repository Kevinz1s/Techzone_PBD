
@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <h2 class="mb-2">Kartu Stok</h2>
    <p class="text-muted">Monitoring pergerakan stok barang.</p>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Ringkasan Stok --}}
    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Total Jenis Barang</h6>
                    <h3>{{ $totalBarang }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Total Stok Masuk</h6>
                    <h3 class="text-success">
                        {{ number_format($totalMasuk, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Total Stok Keluar</h6>
                    <h3 class="text-danger">
                        {{ number_format($totalKeluar, 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel Riwayat Stok --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Riwayat Pergerakan Stok</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="thead-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Barang</th>
                            <th>Jenis Transaksi</th>
                            <th>ID Transaksi</th>
                            <th>Masuk</th>
                            <th>Keluar</th>
                            <th>Stok</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($kartuStok as $index => $item)
                            <tr>
                                <td>
                                    {{ $kartuStok->firstItem() + $index }}
                                </td>

                                <td>
                                    {{ $item->created_at
                                        ? \Carbon\Carbon::parse($item->created_at)->format('d-m-Y H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $item->barang->nama ?? 'Barang tidak ditemukan' }}
                                </td>

                                <td>{{ $item->jenis_transaksi }}</td>

                                <td>{{ $item->idtransaksi }}</td>

                                <td class="text-success">
                                    {{ number_format($item->masuk, 0, ',', '.') }}
                                </td>

                                <td class="text-danger">
                                    {{ number_format($item->keluar, 0, ',', '.') }}
                                </td>

                                <td>
                                    <strong>
                                        {{ number_format(
                                            $daftarBarang->firstWhere('idbarang', $item->idbarang)->stok_tersedia ?? 0,
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                    </strong>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    Belum ada riwayat pergerakan stok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end">
                {{ $kartuStok->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
