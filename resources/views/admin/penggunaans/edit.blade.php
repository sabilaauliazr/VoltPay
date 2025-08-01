@extends('layouts.app') {{-- Sesuaikan dengan layout utama Anda --}}

@section('title', 'Edit Penggunaan Listrik')

@section('content')
<div class="container-fluid">
    <h1>Edit Penggunaan Listrik</h1>
    <p>Perbarui informasi penggunaan listrik di bawah ini.</p>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.penggunaans.update', $penggunaan->id_penggunaan) }}" method="POST">
                @csrf
                @method('PUT') {{-- Penting untuk metode update --}}

                <div class="form-group mb-3">
                    <label for="id_pelanggan">Pelanggan</label>
                    <select class="form-control @error('id_pelanggan') is-invalid @enderror" id="id_pelanggan" name="id_pelanggan" required>
                        <option value="">Pilih Pelanggan</option>
                        @foreach ($pelanggans as $pelanggan)
                            <option value="{{ $pelanggan->id_pelanggan }}" {{ (old('id_pelanggan') == $pelanggan->id_pelanggan || $penggunaan->id_pelanggan == $pelanggan->id_pelanggan) ? 'selected' : '' }}>
                                {{ $pelanggan->nama_pelanggan }} ({{ $pelanggan->nomor_kwh }})
                            </option>
                        @endforeach
                    </select>
                    @error('id_pelanggan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="bulan">Bulan</label>
                    <select class="form-control @error('bulan') is-invalid @enderror" id="bulan" name="bulan" required>
                        <option value="">Pilih Bulan</option>
                        @php
                            $months = [
                                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                            ];
                        @endphp
                        @foreach ($months as $month)
                            <option value="{{ $month }}" {{ (old('bulan') == $month || $penggunaan->bulan == $month) ? 'selected' : '' }}>
                                {{ $month }}
                            </option>
                        @endforeach
                    </select>
                    @error('bulan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="tahun">Tahun</label>
                    <input type="number" class="form-control @error('tahun') is-invalid @enderror" id="tahun" name="tahun" value="{{ old('tahun', $penggunaan->tahun) }}" required min="2000" max="{{ date('Y') }}">
                    @error('tahun')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="meter_awal">Meter Awal</label>
                    <input type="number" class="form-control @error('meter_awal') is-invalid @enderror" id="meter_awal" name="meter_awal" value="{{ old('meter_awal', $penggunaan->meter_awal) }}" required min="0">
                    @error('meter_awal')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="meter_akhir">Meter Akhir</label>
                    <input type="number" class="form-control @error('meter_akhir') is-invalid @enderror" id="meter_akhir" name="meter_akhir" value="{{ old('meter_akhir', $penggunaan->meter_akhir) }}" required min="0">
                    @error('meter_akhir')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.penggunaans.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection