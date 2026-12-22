
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Detail Penerimaan #{{ $penerimaan->idpenerimaan }}</h3>
        <a href="{{ route('admin.penerimaan.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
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
            <p><strong>ID Pengadaan:</strong> {{ $penerimaan->idpengadaan }}</p>
            <p><strong>Vendor:</strong> {{ $penerimaan->pengadaan->vendor->nama_vendor ?? '-' }}</p>
            <p><strong>Tanggal Penerimaan:</strong> {{ $penerimaan->created_at }}</p>
            <p>
                <strong>Status:</strong>
                @if($penerimaan->status == '1')
                    <span class="badge bg-success">Selesai</span>
                @else
                    <span class="badge bg-warning text-dark">Proses</span>
                @endif
            </p>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">Progres Penerimaan Barang</div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Jumlah Dipesan</th>
                        <th>Sudah Diterima</th>
                        <th>Sisa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($penerimaan->pengadaan->detail as $index => $detail)
                        @php
                            $diterima = $penerimaan->detail
                                ->where('barang_idbarang', $detail->idbarang)
                                ->sum('jumlah_terima');

                            $sisa = $detail->jumlah - $diterima;
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $detail->barang->nama ?? '-' }}</td>
                            <td>{{ $detail->jumlah }}</td>
                            <td>{{ $diterima }}</td>
                            <td>
                                @if($sisa > 0)
                                    <span class="badge bg-warning text-dark">{{ $sisa }}</span>
                                @else
                                    <span class="badge bg-success">0</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if($penerimaan->status != '1')
        <div class="card mb-4">
            <div class="card-header">Tambah Barang Diterima</div>
            <div class="card-body">
                <form action="{{ route('admin.penerimaan.detail.store', $penerimaan->idpenerimaan) }}"
                      method="POST"
                      id="formPenerimaan">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Pilih Barang</label>

                        <select name="idbarang"
                                id="idbarang"
                                class="form-control"
                                required>
                            <option value="">-- Pilih Barang --</option>

                            @foreach($penerimaan->pengadaan->detail as $detail)
                                @php
                                    $diterima = $penerimaan->detail
                                        ->where('barang_idbarang', $detail->idbarang)
                                        ->sum('jumlah_terima');

                                    $sisa = $detail->jumlah - $diterima;
                                @endphp

                                @if($sisa > 0)
                                    <option value="{{ $detail->idbarang }}"
                                            data-harga="{{ $detail->harga_satuan }}"
                                        {{ old('idbarang') == $detail->idbarang ? 'selected' : '' }}>
                                        {{ $detail->barang->nama ?? 'Barang tidak ditemukan' }}
                                        (Sisa: {{ $sisa }})
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jumlah Diterima</label>
                            <input type="number"
                                   name="jumlah"
                                   min="1"
                                   value="{{ old('jumlah', 1) }}"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga Satuan</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number"
                                       name="harga_satuan"
                                       id="harga_satuan"
                                       min="1"
                                       step="1"
                                       value="{{ old('harga_satuan') }}"
                                       class="form-control"
                                       required>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Tambahkan Barang
                    </button>
                </form>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header">Riwayat Barang yang Sudah Diterima</div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penerimaan->detail as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->barang->nama ?? '-' }}</td>
                            <td>{{ $item->jumlah_terima }}</td>
                            <td>Rp {{ number_format($item->harga_satuan_terima, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($item->sub_total_terima, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada barang yang diterima.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const barangSelect = document.getElementById('idbarang');
    const hargaInput = document.getElementById('harga_satuan');

    if (!barangSelect || !hargaInput) {
        return;
    }

    function tampilkanHarga() {
        const selectedOption = barangSelect.options[barangSelect.selectedIndex];

        if (!selectedOption || !selectedOption.value) {
            hargaInput.value = '';
            return;
        }

        hargaInput.value = selectedOption.dataset.harga || '';
    }

    barangSelect.addEventListener('change', tampilkanHarga);

    if (barangSelect.value) {
        tampilkanHarga();
    }
});
</script>
@endsection
