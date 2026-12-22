
@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Dashboard Admin</h2>

    <p>
        Selamat datang,
        <strong>{{ Auth::user()->username }}</strong>!
    </p>

    <div class="row">

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Total Barang</h6>
                    <h2>{{ $jumlahBarang }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Total Pengguna</h6>
                    <h2>{{ $jumlahUser }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Total Vendor</h6>
                    <h2>{{ $jumlahVendor }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6>Total Penjualan</h6>
                    <h2>{{ $jumlahPenjualan }}</h2>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
