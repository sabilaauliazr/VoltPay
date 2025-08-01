@extends('layouts.app')

@section('title', 'Manajemen Tagihan')

@section('content')
<div class="container-fluid">
    <h1>Manajemen Tagihan</h1>
    <p class="lead">Kelola semua tagihan listrik pelanggan.</p>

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
            Daftar Tagihan
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID Tagihan</th>
                            <th>Pelanggan</th>
                            <th>No. KWH</th>
                            <th>Bulan/Tahun</th>
                            <th>Jumlah Meter (kWh)</th>
                            <th>Total Bayar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tagihans as $tagihan)
                            <tr>
                                <td>{{ $tagihan->id_tagihan }}</td>
                                <td>{{ $tagihan->pelanggan->nama_pelanggan ?? 'N/A' }}</td>
                                <td>{{ $tagihan->pelanggan->nomor_kwh ?? 'N/A' }}</td>
                                <td>{{ $tagihan->bulan }}/{{ $tagihan->tahun }}</td>
                                <td>{{ $tagihan->jumlah_meter }}</td>
                                <td>Rp {{ number_format($tagihan->total_bayar, 0, ',', '.') }}</td>
                                <td>
                                    @if ($tagihan->status == 'Belum Lunas')
                                        <span class="badge badge-danger">{{ $tagihan->status }}</span>
                                    @elseif ($tagihan->status == 'Menunggu Konfirmasi')
                                        <span class="badge badge-warning">{{ $tagihan->status }}</span>
                                    @elseif ($tagihan->status == 'Lunas')
                                        <span class="badge badge-success">{{ $tagihan->status }}</span>
                                    @else
                                        <span class="badge badge-secondary">{{ $tagihan->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.tagihans.show', $tagihan->id_tagihan) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                    <a href="{{ route('admin.tagihans.edit', $tagihan->id_tagihan) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit Status
                                    </a>
                                    <form action="{{ route('admin.tagihans.destroy', $tagihan->id_tagihan) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus tagihan ini? Ini juga akan menghapus pembayaran terkait jika ada.')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">Tidak ada data tagihan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center">
                {{ $tagihans->links() }}
            </div>
        </div>
    </div>
</div>
@endsection