@extends('layouts.app')

@section('title', 'Manajemen Penggunaan Listrik')

@section('content')
<div class="container-fluid">
    <h1>Manajemen Penggunaan Listrik</h1>
    <p class="lead">Kelola catatan penggunaan listrik pelanggan.</p>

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
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            Daftar Penggunaan
            <button type="button" class="btn btn-light btn-sm" data-toggle="modal" data-target="#addPenggunaanModal">
                <i class="fas fa-plus"></i> Tambah Penggunaan
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Pelanggan</th>
                            <th>No. KWH</th>
                            <th>Bulan/Tahun</th>
                            <th>Meter Awal</th>
                            <th>Meter Akhir</th>
                            <th>Jumlah Meter (kWh)</th>
                            <th>Tgl Cek</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penggunaans as $penggunaan)
                            <tr>
                                <td>{{ $penggunaan->id_penggunaan }}</td>
                                <td>{{ $penggunaan->pelanggan->nama_pelanggan ?? 'N/A' }}</td>
                                <td>{{ $penggunaan->pelanggan->nomor_kwh ?? 'N/A' }}</td>
                                <td>{{ $penggunaan->bulan }}/{{ $penggunaan->tahun }}</td>
                                <td>{{ $penggunaan->meter_awal }}</td>
                                <td>{{ $penggunaan->meter_akhir }}</td>
                                <td>{{ $penggunaan->jumlah_meter }}</td>
                                <td>{{ \Carbon\Carbon::parse($penggunaan->tanggal_cek)->format('d M Y') }}</td>
                                <td>
                                    <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editPenggunaanModal{{ $penggunaan->id_penggunaan }}">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <form action="{{ route('admin.penggunaans.destroy', $penggunaan->id_penggunaan) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus penggunaan ini? Ini juga akan menghapus tagihan terkait.')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Edit Penggunaan Modal -->
                            <div class="modal fade" id="editPenggunaanModal{{ $penggunaan->id_penggunaan }}" tabindex="-1" role="dialog" aria-labelledby="editPenggunaanModalLabel{{ $penggunaan->id_penggunaan }}" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editPenggunaanModalLabel{{ $penggunaan->id_penggunaan }}">Edit Penggunaan</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form action="{{ route('admin.penggunaans.update', $penggunaan->id_penggunaan) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label for="edit_id_pelanggan_{{ $penggunaan->id_penggunaan }}">Pelanggan</label>
                                                    <select class="form-control" id="edit_id_pelanggan_{{ $penggunaan->id_penggunaan }}" name="id_pelanggan" required>
                                                        @foreach ($pelanggans as $pelanggan)
                                                            <option value="{{ $pelanggan->id_pelanggan }}" {{ $penggunaan->id_pelanggan == $pelanggan->id_pelanggan ? 'selected' : '' }}>
                                                                {{ $pelanggan->nama_pelanggan }} ({{ $pelanggan->nomor_kwh }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="edit_bulan_{{ $penggunaan->id_penggunaan }}">Bulan</label>
                                                    <select class="form-control" id="edit_bulan_{{ $penggunaan->id_penggunaan }}" name="bulan" required>
                                                        @php
                                                            $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                                        @endphp
                                                        @foreach ($months as $month)
                                                            <option value="{{ $month }}" {{ $penggunaan->bulan == $month ? 'selected' : '' }}>{{ $month }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="edit_tahun_{{ $penggunaan->id_penggunaan }}">Tahun</label>
                                                    <input type="number" class="form-control" id="edit_tahun_{{ $penggunaan->id_penggunaan }}" name="tahun" value="{{ $penggunaan->tahun }}" required min="2000" max="{{ Carbon\Carbon::now()->year + 1 }}">
                                                </div>
                                                <div class="form-group">
                                                    <label for="edit_meter_awal_{{ $penggunaan->id_penggunaan }}">Meter Awal</label>
                                                    <input type="number" class="form-control" id="edit_meter_awal_{{ $penggunaan->id_penggunaan }}" name="meter_awal" value="{{ $penggunaan->meter_awal }}" required min="0">
                                                </div>
                                                <div class="form-group">
                                                    <label for="edit_meter_akhir_{{ $penggunaan->id_penggunaan }}">Meter Akhir</label>
                                                    <input type="number" class="form-control" id="edit_meter_akhir_{{ $penggunaan->id_penggunaan }}" name="meter_akhir" value="{{ $penggunaan->meter_akhir }}" required min="0">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">Tidak ada data penggunaan listrik.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center">
                {{ $penggunaans->links() }}
            </div>
        </div>
    </div>

    <!-- Add Penggunaan Modal -->
    <div class="modal fade" id="addPenggunaanModal" tabindex="-1" role="dialog" aria-labelledby="addPenggunaanModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addPenggunaanModalLabel">Tambah Penggunaan Baru</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('admin.penggunaans.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="id_pelanggan">Pelanggan</label>
                            <select class="form-control" id="id_pelanggan" name="id_pelanggan" required>
                                <option value="">Pilih Pelanggan</option>
                                @foreach ($pelanggans as $pelanggan)
                                    <option value="{{ $pelanggan->id_pelanggan }}" {{ old('id_pelanggan') == $pelanggan->id_pelanggan ? 'selected' : '' }}>
                                        {{ $pelanggan->nama_pelanggan }} ({{ $pelanggan->nomor_kwh }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="bulan">Bulan</label>
                            <select class="form-control" id="bulan" name="bulan" required>
                                @php
                                    $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                                @endphp
                                <option value="">Pilih Bulan</option>
                                @foreach ($months as $month)
                                    <option value="{{ $month }}" {{ old('bulan') == $month ? 'selected' : '' }}>{{ $month }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="tahun">Tahun</label>
                            <input type="number" class="form-control" id="tahun" name="tahun" value="{{ old('tahun', Carbon\Carbon::now()->year) }}" required min="2000" max="{{ Carbon\Carbon::now()->year + 1 }}">
                        </div>
                        <div class="form-group">
                            <label for="meter_awal">Meter Awal</label>
                            <input type="number" class="form-control" id="meter_awal" name="meter_awal" value="{{ old('meter_awal', 0) }}" required min="0">
                        </div>
                        <div class="form-group">
                            <label for="meter_akhir">Meter Akhir</label>
                            <input type="number" class="form-control" id="meter_akhir" name="meter_akhir" value="{{ old('meter_akhir', 0) }}" required min="0">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection