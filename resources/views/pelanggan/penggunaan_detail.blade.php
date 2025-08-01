@extends('layouts.app')

@section('title', 'Detail Penggunaan Listrik')

@section('content')
<div class="container-fluid">
    <h1>Detail Penggunaan Listrik</h1>
    <p>Informasi lengkap mengenai penggunaan listrik Anda.</p>

    <div class="card">
        <div class="card-header">
            Detail Penggunaan Periode {{ $penggunaan->bulan }} {{ $penggunaan->tahun }}
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4"><strong>Nomor Meter:</strong></div>
                <div class="col-md-8">{{ $penggunaan->pelanggan->nomor_kwh ?? 'N/A' }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Nama Pelanggan:</strong></div>
                <div class="col-md-8">{{ $penggunaan->pelanggan->nama_pelanggan ?? 'N/A' }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Bulan Penggunaan:</strong></div>
                <div class="col-md-8">{{ $penggunaan->bulan }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Tahun Penggunaan:</strong></div>
                <div class="col-md-8">{{ $penggunaan->tahun }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Meter Awal:</strong></div>
                <div class="col-md-8">{{ number_format($penggunaan->meter_awal) }} kWh</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Meter Akhir:</strong></div>
                <div class="col-md-8">{{ number_format($penggunaan->meter_akhir) }} kWh</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Jumlah Pemakaian:</strong></div>
                <div class="col-md-8">{{ number_format($penggunaan->jumlah_meter) }} kWh</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Tanggal Dicatat:</strong></div>
                <div class="col-md-8">{{ $penggunaan->created_at->format('d M Y H:i') }}</div>
            </div>
        </div>
        <div class="card-footer text-right">
            <a href="{{ route('pelanggan.riwayat_penggunaan') }}" class="btn btn-secondary">Kembali ke Riwayat</a>
        </div>
    </div>
</div>
@endsection
