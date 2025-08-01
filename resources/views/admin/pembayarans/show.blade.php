@extends('layouts.app')

@section('title', 'Detail Pembayaran')

@section('content')
<div class="container-fluid">
    <h1>Detail Pembayaran</h1>
    <p>Informasi lengkap mengenai pembayaran ini.</p>

    <div class="card">
        <div class="card-header">
            Detail Pembayaran #{{ $pembayaran->id_pembayaran }}
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4"><strong>ID Tagihan:</strong></div>
                <div class="col-md-8">{{ $pembayaran->id_tagihan }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Nomor Meter:</strong></div>
                <div class="col-md-8">{{ $pembayaran->tagihan->penggunaan->pelanggan->nomor_kwh ?? 'N/A' }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Nama Pelanggan:</strong></div>
                <div class="col-md-8">{{ $pembayaran->tagihan->penggunaan->pelanggan->nama_pelanggan ?? 'N/A' }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Bulan Tagih:</strong></div>
                <div class="col-md-8">
                    {{-- Mengambil bulan dari relasi tagihan, jika ada, atau dari pembayaran itu sendiri --}}
                    {{ $pembayaran->tagihan->bulan ?? $pembayaran->bulan_bayar ?? 'N/A' }}
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Tahun Tagih:</strong></div>
                <div class="col-md-8">
                    {{-- Mengambil tahun dari relasi tagihan, jika ada, atau dari pembayaran itu sendiri --}}
                    {{ $pembayaran->tagihan->tahun ?? $pembayaran->tahun_bayar ?? 'N/A' }}
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Tanggal Pembayaran:</strong></div>
                <div class="col-md-8">
                    {{-- Memastikan tanggal_bayar tidak null sebelum diformat --}}
                    {{ $pembayaran->tanggal_bayar ? $pembayaran->tanggal_bayar->format('d M Y H:i') : 'N/A' }}
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Jumlah Bayar:</strong></div>
                <div class="col-md-8">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4"><strong>Status:</strong></div>
                <div class="col-md-8">
                    @if ($pembayaran->status == 'Dikonfirmasi')
                        <span class="badge bg-success text-white">Dikonfirmasi</span>
                    @else
                        <span class="badge bg-warning text-dark">Menunggu Konfirmasi</span>
                    @endif
                </div>
            </div>
            @if ($pembayaran->bukti_pembayaran)
                <div class="row mb-3">
                    <div class="col-md-4"><strong>Bukti Pembayaran:</strong></div>
                    <div class="col-md-8">
                        {{-- Asumsi bukti pembayaran adalah path ke file di storage/app/public --}}
                        <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" target="_blank" class="btn btn-sm btn-primary">Lihat Bukti</a>
                    </div>
                </div>
            @endif
                    <div class="row mb-3">
            <div class="col-md-4"><strong>Tanggal Dibuat:</strong></div>
            <div class="col-md-8">
                {{-- PERBAIKAN DI SINI: Cek apakah created_at tidak null sebelum memformat --}}
                {{ $pembayaran->created_at ? $pembayaran->created_at->format('d M Y H:i') : '-' }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4"><strong>Terakhir Diperbarui:</strong></div>
            <div class="col-md-8">
                {{-- PERBAIKAN DI SINI: Cek apakah updated_at tidak null sebelum memformat --}}
                {{ $pembayaran->updated_at ? $pembayaran->updated_at->format('d M Y H:i') : '-' }}
            </div>
        </div>
        <div class="card-footer text-end">
            <a href="{{ route('admin.pembayarans.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection