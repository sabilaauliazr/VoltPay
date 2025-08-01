@extends('layouts.app')

@section('title', 'Riwayat Penggunaan Listrik')

@section('content')
<div class="container-fluid">
    <h1>Riwayat Penggunaan Listrik</h1>
    <p>Lihat semua catatan penggunaan listrik Anda.</p>

    <div class="card">
        <div class="card-header">
            Daftar Penggunaan
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Bulan</th>
                        <th>Tahun</th>
                        <th>Meter Awal</th>
                        <th>Meter Akhir</th>
                        <th>Jumlah Meter (kWh)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatPenggunaan as $penggunaan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $penggunaan->bulan }}</td>
                            <td>{{ $penggunaan->tahun }}</td>
                            <td>{{ number_format($penggunaan->meter_awal) }}</td>
                            <td>{{ number_format($penggunaan->meter_akhir) }}</td>
                            <td>{{ number_format($penggunaan->jumlah_meter) }} kWh</td>
                            <td>
                                <a href="{{ route('pelanggan.riwayat_penggunaan.show', $penggunaan->id_penggunaan) }}" class="btn btn-sm btn-info">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada riwayat penggunaan listrik.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer text-right">
            <a href="{{ route('pelanggan.dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
        </div>
    </div>
</div>
@endsection
