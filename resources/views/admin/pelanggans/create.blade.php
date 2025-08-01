@extends('layouts.app')

@section('title', 'Tambah Pelanggan Baru')

@section('content')
    <div class="container-fluid">
        <h1>Tambah Pelanggan Baru</h1>
        <p>Isi formulir di bawah ini untuk menambahkan pelanggan baru.</p>

        <div class="card">
            <div class="card-header">
                Form Tambah Pelanggan
            </div>
            <div class="card-body">
                <form action="{{ route('admin.pelanggans.store') }}" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="username">Username</label>
                        <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" required autofocus>
                        @error('username')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="password">Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    </div>
                    <div class="form-group mb-3">
                        <label for="nomor_kwh">Nomor KWH</label>
                        <input type="text" class="form-control @error('nomor_kwh') is-invalid @enderror" id="nomor_kwh" name="nomor_kwh" value="{{ old('nomor_kwh') }}" required>
                        @error('nomor_kwh')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="nama_pelanggan">Nama Pelanggan</label>
                        <input type="text" class="form-control @error('nama_pelanggan') is-invalid @enderror" id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" required>
                        @error('nama_pelanggan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="alamat">Alamat</label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3" required>{{ old('alamat') }}</textarea>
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
                                <option value="{{ $tarif->id_tarif }}" {{ old('id_tarif') == $tarif->id_tarif ? 'selected' : '' }}>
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
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('admin.pelanggans.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
@endsection