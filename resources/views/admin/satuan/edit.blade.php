
@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Satuan</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.satuan.update', $satuan->idsatuan) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Satuan</label>
                    <input type="text" name="nama_satuan"
                           class="form-control"
                           value="{{ old('nama_satuan', $satuan->nama_satuan) }}"
                           maxlength="45" required>
                    @error('nama_satuan')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.satuan.index') }}"
                   class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
