
@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Margin Penjualan</h2>

        <a href="{{ route('admin.margin-penjualan.create') }}"
           class="btn btn-primary">
            + Tambah Margin
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>ID Margin</th>
                            <th>Persentase</th>
                            <th>Status</th>
                            <th>Dibuat Oleh</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($margin as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->idmargin_penjualan }}</td>
                                <td>{{ $item->persen }}%</td>
                                <td>
                                    @if ($item->status == 1)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td>{{ $item->username ?? '-' }}</td>
                                <td>{{ $item->created_at ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('admin.margin-penjualan.edit', $item->idmargin_penjualan) }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    @if ($item->status != 1)
                                        <form action="{{ route('admin.margin-penjualan.aktifkan', $item->idmargin_penjualan) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Aktifkan margin ini?')">
                                            @csrf

                                            <button class="btn btn-success btn-sm">
                                                Aktifkan
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada data margin.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>
@endsection
