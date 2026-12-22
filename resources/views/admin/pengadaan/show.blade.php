
@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Detail Pengadaan #{{ $pengadaan->idpengadaan }}</h2>

        <a href="{{ route('admin.pengadaan.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-2">
                    <strong>Vendor:</strong>
                    {{ $pengadaan->vendor->nama_vendor ?? '-' }}
                </div>

                <div class="col-md-6 mb-2">
                    <strong>Tanggal:</strong>
                    {{ $pengadaan->timestamp }}
                </div>

                <div class="col-md-6 mb-2">
                    <strong>Admin:</strong>
                    {{ $pengadaan->user->username ?? '-' }}
                </div>

                <div class="col-md-6 mb-2">
                    <strong>Status:</strong>
                    {{ $pengadaan->status == '1' ? 'Selesai' : 'Belum Selesai' }}
                </div>
            </div>
        </div>
    </div>

    {{-- FORM TAMBAH BARANG HANYA UNTUK PENGADAAN BELUM SELESAI --}}
    @if ((string) $pengadaan->status === '0')

        <div class="card shadow-sm mb-4">
            <div class="card-header fw-bold">
                Tambah Barang Pengadaan
            </div>

            <div class="card-body">

                <form action="{{ route('admin.pengadaan.detail.store', $pengadaan->idpengadaan) }}"
                      method="POST">
                    @csrf

                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Barang</label>

                            <select name="idbarang"
                                    id="idbarang"
                                    class="form-select"
                                    required>
                                <option value="">-- Pilih Barang --</option>

                                @foreach ($barang as $item)
                                    <option value="{{ $item->idbarang }}"
                                            data-harga="{{ $item->harga }}"
                                        {{ old('idbarang') == $item->idbarang ? 'selected' : '' }}>
                                        {{ $item->nama }}
                                    </option>
                                @endforeach
                            </select>

                            @error('idbarang')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Harga Satuan</label>

                            <input type="number"
                                   name="harga_satuan"
                                   id="harga_satuan"
                                   class="form-control"
                                   min="1"
                                   value="{{ old('harga_satuan') }}"
                                   readonly
                                   required>

                            @error('harga_satuan')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Jumlah</label>

                            <input type="number"
                                   name="jumlah"
                                   class="form-control"
                                   min="1"
                                   value="{{ old('jumlah', 1) }}"
                                   required>

                            @error('jumlah')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <button type="submit" class="btn btn-primary">
                        Tambahkan Barang
                    </button>

                </form>

            </div>
        </div>

    @else

        <div class="alert alert-info">
            Pengadaan ini sudah selesai. Barang tidak dapat ditambahkan atau diubah lagi.
        </div>

    @endif

    {{-- DAFTAR BARANG --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-bold">
            Daftar Barang Pengadaan
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pengadaan->detail as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->barang->nama ?? '-' }}</td>
                            <td>
                                Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                            </td>
                            <td>{{ $item->jumlah }}</td>
                            <td>
                                Rp {{ number_format($item->sub_total, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada barang dalam pengadaan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

    {{-- TOTAL PENGADAAN --}}
    <div class="card shadow-sm">
        <div class="card-body">

            <div class="row justify-content-end">
                <div class="col-md-5">

                    <div class="d-flex justify-content-between mb-2">
                        <strong>Subtotal:</strong>
                        <span>
                            Rp {{ number_format($pengadaan->subtotal_nilai, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <strong>PPN (11%):</strong>
                        <span>
                            Rp {{ number_format($pengadaan->ppn, 0, ',', '.') }}
                        </span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <strong>Total Pengadaan:</strong>
                        <strong class="text-primary">
                            Rp {{ number_format($pengadaan->total_nilai, 0, ',', '.') }}
                        </strong>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

@if ((string) $pengadaan->status === '0')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const barangSelect = document.getElementById('idbarang');
    const hargaInput = document.getElementById('harga_satuan');

    function tampilkanHarga() {
        const selectedOption = barangSelect.options[barangSelect.selectedIndex];

        if (!selectedOption || !selectedOption.value) {
            hargaInput.value = '';
            return;
        }

        hargaInput.value = selectedOption.dataset.harga || '';
    }

    barangSelect.addEventListener('change', tampilkanHarga);
    tampilkanHarga();
});
</script>
@endif

@endsection
