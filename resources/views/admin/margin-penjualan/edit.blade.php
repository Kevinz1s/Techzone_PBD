
@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Margin Penjualan</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.margin-penjualan.update', $margin->idmargin_penjualan) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Persentase Margin (%)</label>

                    <input type="number"
                           name="persen"
                           class="form-control"
                           step="0.01"
                           min="0.01"
                           max="100"
                           value="{{ old('persen', $margin->persen) }}"
                           required>

                    @error('persen')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.margin-penjualan.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </form>

        </div>
    </div>
</div>
@endsection
