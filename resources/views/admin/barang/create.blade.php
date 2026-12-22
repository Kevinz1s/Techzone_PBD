
@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">Tambah Barang</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.barang.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Jenis Barang</label>
                    <select name="jenis" class="form-select" required>
                        <option value="">-- Pilih Jenis --</option>
                        <option value="P" {{ old('jenis') == 'P' ? 'selected' : '' }}>P</option>
                        <option value="K" {{ old('jenis') == 'K' ? 'selected' : '' }}>K</option>
                    </select>
                    @error('jenis')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama"
                           class="form-control"
                           value="{{ old('nama') }}"
                           maxlength="45" required>
                    @error('nama')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Satuan</label>
                    <select name="idsatuan" class="form-select" required>
                        <option value="">-- Pilih Satuan --</option>
                        @foreach ($satuan as $item)
                            <option value="{{ $item->idsatuan }}"
                                {{ old('idsatuan') == $item->idsatuan ? 'selected' : '' }}>
                                {{ $item->nama_satuan }}
                            </option>
                        @endforeach
                    </select>
                    @error('idsatuan')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga"
                           class="form-control"
                           value="{{ old('harga') }}"
                           min="0" required>
                    @error('harga')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="{{ route('admin.barang.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

</div>
@endsection
