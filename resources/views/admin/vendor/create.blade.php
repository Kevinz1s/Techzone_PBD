
@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Tambah Vendor</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.vendor.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Vendor</label>
                    <input type="text"
                           name="nama_vendor"
                           class="form-control"
                           value="{{ old('nama_vendor') }}"
                           maxlength="255"
                           required>

                    @error('nama_vendor')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Badan Hukum</label>
                    <select name="badan_hukum" class="form-select" required>
                        <option value="">-- Pilih Badan Hukum --</option>
                        <option value="Y" {{ old('badan_hukum') == 'Y' ? 'selected' : '' }}>
                            Ya
                        </option>
                        <option value="N" {{ old('badan_hukum') == 'N' ? 'selected' : '' }}>
                            Tidak
                        </option>
                    </select>

                    @error('badan_hukum')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>

                <a href="{{ route('admin.vendor.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
