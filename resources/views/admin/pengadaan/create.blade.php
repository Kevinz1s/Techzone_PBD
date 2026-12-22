
@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">Buat Pengadaan Baru</h2>

    <form action="{{ route('admin.pengadaan.store') }}" method="POST" id="formPengadaan">
        @csrf

        <div class="card shadow-sm mb-4">
            <div class="card-header fw-bold">Informasi Pengadaan</div>
            <div class="card-body">
                <label class="form-label">Pilih Vendor</label>

                <select name="vendor_idvendor" class="form-select" required>
                    <option value="">-- Pilih Vendor --</option>

                    @foreach ($vendor as $item)
                        <option value="{{ $item->idvendor }}"
                            {{ old('vendor_idvendor') == $item->idvendor ? 'selected' : '' }}>
                            {{ $item->nama_vendor }}
                        </option>
                    @endforeach
                </select>

                @error('vendor_idvendor')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header fw-bold">Tambah Barang Pengadaan</div>

            <div class="card-body">
                <div class="row align-items-end">

                    <div class="col-md-5 mb-3">
                        <label class="form-label">Barang</label>
                        <select id="idbarang" class="form-select">
                            <option value="">-- Pilih Barang --</option>

                            @foreach ($barang as $item)
                                <option value="{{ $item->idbarang }}"
                                        data-harga="{{ $item->harga }}">
                                    {{ $item->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Harga Satuan</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number"
                                   id="harga_satuan"
                                   class="form-control"
                                   min="1"
                                   step="1"
                                   placeholder="Masukkan harga"
                                   required>
                        </div>
                    </div>

                    <div class="col-md-2 mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number"
                               id="jumlah"
                               class="form-control"
                               min="1"
                               value="1">
                    </div>

                    <div class="col-md-2 mb-3">
                        <button type="button" id="btnTambah" class="btn btn-primary w-100">
                            Tambahkan
                        </button>
                    </div>

                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header fw-bold">Daftar Barang Pengadaan</div>

            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Harga Satuan</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="daftarBarang">
                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada barang ditambahkan.
                            </td>
                        </tr>
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">Total</th>
                            <th id="totalPengadaan">Rp 0</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <button type="submit" class="btn btn-success" id="btnSimpan">
            Simpan Pengadaan
        </button>

        <a href="{{ route('admin.pengadaan.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const barangSelect = document.getElementById('idbarang');
    const hargaInput = document.getElementById('harga_satuan');
    const jumlahInput = document.getElementById('jumlah');
    const daftarBarang = document.getElementById('daftarBarang');
    const totalElement = document.getElementById('totalPengadaan');
    const form = document.getElementById('formPengadaan');

    let daftar = [];

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    barangSelect.addEventListener('change', function () {
        const option = this.options[this.selectedIndex];

        hargaInput.value = option.value ? option.dataset.harga : '';
    });

    document.getElementById('btnTambah').addEventListener('click', function () {
        const option = barangSelect.options[barangSelect.selectedIndex];
        const idbarang = barangSelect.value;
        const jumlah = parseInt(jumlahInput.value);
        const harga = Number(hargaInput.value);

        if (!idbarang) {
            alert('Silakan pilih barang terlebih dahulu.');
            return;
        }

        if (!Number.isInteger(harga) || harga < 1) {
            alert('Harga satuan harus lebih dari 0.');
            hargaInput.focus();
            return;
        }

        if (!Number.isInteger(jumlah) || jumlah < 1) {
            alert('Jumlah barang minimal 1.');
            jumlahInput.focus();
            return;
        }

        if (daftar.some(item => item.idbarang === idbarang)) {
            alert('Barang tersebut sudah ada dalam daftar.');
            return;
        }

        daftar.push({
            idbarang: idbarang,
            nama: option.text.trim(),
            harga: harga,
            jumlah: jumlah
        });

        renderDaftar();

        barangSelect.value = '';
        hargaInput.value = '';
        jumlahInput.value = 1;
    });

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function renderDaftar() {
        daftarBarang.innerHTML = '';
        let total = 0;

        if (daftar.length === 0) {
            daftarBarang.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center">
                        Belum ada barang ditambahkan.
                    </td>
                </tr>
            `;
        }

        daftar.forEach((item, index) => {
            const subtotal = item.harga * item.jumlah;
            total += subtotal;

            daftarBarang.innerHTML += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${escapeHtml(item.nama)}</td>
                    <td>${formatRupiah(item.harga)}</td>
                    <td>${item.jumlah}</td>
                    <td>${formatRupiah(subtotal)}</td>
                    <td>
                        <button type="button"
                                class="btn btn-danger btn-sm"
                                onclick="hapusBarang(${index})">
                            Hapus
                        </button>
                    </td>
                </tr>

                <input type="hidden"
                       name="items[${index}][idbarang]"
                       value="${item.idbarang}">

                <input type="hidden"
                       name="items[${index}][harga_satuan]"
                       value="${item.harga}">

                <input type="hidden"
                       name="items[${index}][jumlah]"
                       value="${item.jumlah}">
            `;
        });

        totalElement.textContent = formatRupiah(total);
    }

    window.hapusBarang = function (index) {
        daftar.splice(index, 1);
        renderDaftar();
    };

    form.addEventListener('submit', function (event) {
        if (daftar.length === 0) {
            event.preventDefault();
            alert('Tambahkan minimal satu barang sebelum menyimpan pengadaan.');
        }
    });
});
</script>
@endsection
