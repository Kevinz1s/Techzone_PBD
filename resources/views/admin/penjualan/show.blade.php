
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Detail Penjualan #{{ $penjualan->idpenjualan }}</h3>

        <a href="{{ $prefix === 'kasir' ? route('kasir.dashboard') : route('admin.penjualan.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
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

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>ID Penjualan:</strong> {{ $penjualan->idpenjualan }}</p>
            <p><strong>Tanggal:</strong> {{ $penjualan->created_at }}</p>
            <p><strong>Kasir:</strong> {{ $penjualan->user->username ?? '-' }}</p>
            <p><strong>Margin:</strong> {{ $penjualan->margin->persen ?? '-' }}%</p>

            <p>
                <strong>Status:</strong>
                @if($penjualan->status == 1)
                    <span class="badge bg-success">Selesai</span>
                @else
                    <span class="badge bg-warning text-dark">Belum Selesai</span>
                @endif
            </p>
        </div>
    </div>

    @if($penjualan->status != 1)
        <div class="card mb-4">
            <div class="card-header">Tambah Barang</div>

            <div class="card-body">
                <form action="{{ route($prefix . '.penjualan.detail.store', $penjualan->idpenjualan) }}"
                      method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Pilih Barang</label>

                        <select name="idbarang" class="form-control" required>
                            <option value="">-- Pilih Barang --</option>

                            @foreach($barang as $item)
                                <option value="{{ $item->idbarang }}"
                                    {{ old('idbarang') == $item->idbarang ? 'selected' : '' }}>
                                    {{ $item->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah</label>

                        <input type="number"
                               name="jumlah"
                               min="1"
                               value="{{ old('jumlah') }}"
                               class="form-control"
                               required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Tambahkan Barang
                    </button>
                </form>
            </div>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">Daftar Barang Terjual</div>

        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($penjualan->detail as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->barang->nama ?? '-' }}</td>
                            <td>Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                            <td>{{ $item->jumlah }}</td>
                            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada barang yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <p>
                <strong>Subtotal:</strong>
                Rp {{ number_format($penjualan->subtotal_nilai, 0, ',', '.') }}
            </p>

            <p>
                <strong>PPN:</strong>
                Rp {{ number_format($penjualan->ppn, 0, ',', '.') }}
            </p>

            <h5>
                <strong>Total:</strong>
                Rp {{ number_format($penjualan->total_nilai, 0, ',', '.') }}
            </h5>

            @if($penjualan->status != 1)
                <hr>

                <form action="{{ route($prefix . '.penjualan.selesai', $penjualan->idpenjualan) }}"
                      method="POST"
                      onsubmit="return confirm('Apakah pembayaran sudah selesai dan transaksi ingin diselesaikan?')">
                    @csrf

                    <button type="submit" class="btn btn-success">
                        Selesaikan Transaksi
                    </button>
                </form>
            @else
                <div class="alert alert-success mt-3 mb-0">
                    Transaksi sudah selesai.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
