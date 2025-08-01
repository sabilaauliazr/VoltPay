@extends('layouts.app')

@section('title', 'Edit Pelanggan')

@section('content')
    <div class="container-fluid">
        <h1>Edit Pelanggan</h1>
        <p>Perbarui informasi pelanggan di bawah ini.</p>

        <div class="card">
            <div class="card-header">
                Form Edit Pelanggan
            </div>
            <div class="card-body">
                <form action="{{ route('admin.pelanggans.update', $pelanggan->id_pelanggan) }}" method="POST">
                    @csrf
                    @method('PUT') {{-- Penting untuk method update --}}

                    <div class="form-group mb-3">
                        <label for="username">Username</label>
                        <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username', $pelanggan->username) }}" required autofocus>
                        @error('username')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="password">Password (Biarkan kosong jika tidak ingin mengubah)</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                    </div>
                    <div class="form-group mb-3">
                        <label for="nomor_kwh">Nomor KWH</label>
                        <input type="text" class="form-control @error('nomor_kwh') is-invalid @enderror" id="nomor_kwh" name="nomor_kwh" value="{{ old('nomor_kwh', $pelanggan->nomor_kwh) }}" required>
                        @error('nomor_kwh')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="nama_pelanggan">Nama Pelanggan</label>
                        <input type="text" class="form-control @error('nama_pelanggan') is-invalid @enderror" id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}" required>
                        @error('nama_pelanggan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="alamat">Alamat</label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3" required>{{ old('alamat', $pelanggan->alamat) }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="id_tarif">Tarif Daya</label>
                        <select class="form-control @error('id_tarif') is-invalid @enderror" id="id_tarif" name="id_tarif" required>
                            <option value="">Pilih Tarif Daya</option>
                            @foreach ($tarifs as $tarif)
                                <option value="{{ $tarif->id_tarif }}" {{ old('id_tarif', $pelanggan->id_tarif) == $tarif->id_tarif ? 'selected' : '' }}>
                                    {{ number_format($tarif->daya) }} VA (Rp {{ number_format($tarif->tarif_perkwh, 0, ',', '.') }}/kWh)
                                </option>
                            @endforeach
                        </select>
                        @error('id_tarif')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-success">Perbarui</button>
                    <a href="{{ route('admin.pelanggans.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
@endsection