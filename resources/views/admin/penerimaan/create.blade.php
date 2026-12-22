
@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Buat Penerimaan</h3>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.penerimaan.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pilih Pengadaan</label>
                    <select name="idpengadaan" class="form-control" required>
                        <option value="">-- Pilih Pengadaan --</option>
                        @foreach($pengadaan as $item)
                            <option value="{{ $item->idpengadaan }}"
                                {{ old('idpengadaan') == $item->idpengadaan ? 'selected' : '' }}>
                                Pengadaan #{{ $item->idpengadaan }}
                                - {{ $item->vendor->nama_vendor ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                    @error('idpengadaan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Buat</button>
                <a href="{{ route('admin.penerimaan.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
