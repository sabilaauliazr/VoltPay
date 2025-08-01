@extends('layouts.app')

@section('title', 'Riwayat Penggunaan Listrik Pelanggan')

@section('content')
<div class="container-fluid">
    <h1>Riwayat Penggunaan Listrik Anda</h1>
    <p class="lead">Daftar semua catatan penggunaan listrik Anda.</p>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Daftar Penggunaan
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID Penggunaan</th>
                            <th>Bulan</th>
                            <th>Tahun</th>
                            <th>Meter Awal</th>
                            <th>Meter Akhir</th>
                            <th>Jumlah Meter</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- KOREKSI: Menggunakan $penggunaans --}}
                        @forelse ($penggunaans as $penggunaan)
                            <tr>
                                <td>{{ $penggunaan->id_penggunaan }}</td>
                                <td>{{ $penggunaan->bulan }}</td>
                                <td>{{ $penggunaan->tahun }}</td>
                                <td>{{ $penggunaan->meter_awal }}</td>
                                <td>{{ $penggunaan->meter_akhir }}</td>
                                <td>{{ $penggunaan->jumlah_meter }} kWh</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada riwayat penggunaan listrik.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{-- Tambahkan pagination links jika menggunakan paginate() di controller --}}
            <div class="d-flex justify-content-center">
                {{ $penggunaans->links() }}
            </div>
        </div>
    </div>

    <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
</div>
@endsection