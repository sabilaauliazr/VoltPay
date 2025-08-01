@extends('layouts.app')

@section('title', 'Manajemen Pembayaran Listrik')

@section('content')
<div class="container-fluid">
    <h1>Manajemen Pembayaran Listrik</h1>
    <p>Halaman ini digunakan untuk melihat riwayat pembayaran yang masuk.</p>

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

    <div class="card">
        <div class="card-header">
            Daftar Pembayaran
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID Pembayaran</th>
                            <th>No. Meter</th>
                            <th>Nama Pelanggan</th>
                            <th>Bulan Tagih</th>
                            <th>Tahun Tagih</th>
                            <th>Tanggal Bayar</th>
                            <th>Jumlah Bayar</th>
                            <th>Biaya Admin</th>
                            <th>Total Akhir</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pembayarans as $pembayaran)
                        <tr>
                            <td>{{ $pembayaran->id_pembayaran }}</td>
                            <td>{{ $pembayaran->tagihan->penggunaan->pelanggan->nomor_kwh ?? 'N/A' }}</td>
                            <td>{{ $pembayaran->tagihan->penggunaan->pelanggan->nama_pelanggan ?? 'N/A' }}</td>
                            <td>{{ $pembayaran->tagihan->bulan ?? 'N/A' }}</td>
                            <td>{{ $pembayaran->tagihan->tahun ?? 'N/A' }}</td>
                            <td>{{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d M Y H:i') }}</td>
                            <td>Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($pembayaran->biaya_admin, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}</td>
                            <td>
                                @if ($pembayaran->status == 'Dikonfirmasi')
                                    <span class="badge bg-success text-white">Dikonfirmasi</span>
                                @else
                                    <span class="badge bg-warning text-dark">Menunggu Konfirmasi</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.pembayarans.show', $pembayaran->id_pembayaran) }}" class="btn btn-info btn-sm">Detail</a>
                                @if ($pembayaran->status === 'Menunggu Konfirmasi')
                                    <form action="{{ route('admin.pembayarans.confirm', $pembayaran->id_pembayaran) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Apakah Anda yakin ingin mengkonfirmasi pembayaran ini?');">Konfirmasi</button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.pembayarans.destroy', $pembayaran->id_pembayaran) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus pembayaran ini?');">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center">Tidak ada data pembayaran.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
