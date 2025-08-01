@extends('layouts.app')

@section('title', 'Riwayat Penggunaan Listrik')

@section('content')
<div class="container-fluid">
    <h1>Riwayat Penggunaan Listrik Anda</h1>
    <p class="lead">Daftar semua penggunaan listrik Anda.</p>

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
                            <th>Jumlah Meter</th>
                            <th>Tanggal Cek</th>
                            {{-- <th>Aksi</th> --}} {{-- Kolom Aksi dihapus --}}
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penggunaans as $penggunaan)
                            <tr>
                                <td>{{ $penggunaan->id_penggunaan }}</td>
                                <td>{{ $penggunaan->bulan }}</td>
                                <td>{{ $penggunaan->tahun }}</td>
                                <td>{{ $penggunaan->jumlah_meter }} kWh</td>
                                <td>{{ \Carbon\Carbon::parse($penggunaan->tanggal_cek)->format('d M Y') }}</td>
                                {{-- Tombol Detail dihapus --}}
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada riwayat penggunaan listrik.</td> {{-- Kolom disesuaikan --}}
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