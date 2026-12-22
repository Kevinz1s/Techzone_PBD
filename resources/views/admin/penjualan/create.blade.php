
@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Buat Transaksi Penjualan</h3>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <p>
                <strong>Margin Penjualan Aktif:</strong>
                {{ $margin->persen }}%
            </p>

            <form action="{{ route($prefix . '.penjualan.store') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-primary">
                    Buat Transaksi
                </button>

                <a href="{{ $prefix === 'kasir' ? route('kasir.dashboard') : route('admin.penjualan.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
