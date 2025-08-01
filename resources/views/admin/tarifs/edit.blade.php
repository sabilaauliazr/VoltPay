@extends('layouts.app')

@section('title', 'Edit Tarif')

@section('content')
    <div class="container-fluid">
        <h1>Edit Tarif</h1>
        <p>Perbarui informasi tarif di bawah ini.</p>

        <div class="card">
            <div class="card-header">
                Form Edit Tarif
            </div>
            <div class="card-body">
                <form action="{{ route('admin.tarifs.update', $tarif->id_tarif) }}" method="POST">
                    @csrf
                    @method('PUT') {{-- Penting untuk method update --}}

                    <div class="form-group mb-3">
                        <label for="daya">Daya (VA)</label>
                        <input type="number" class="form-control @error('daya') is-invalid @enderror" id="daya" name="daya" value="{{ old('daya', $tarif->daya) }}" required autofocus min="1">
                        @error('daya')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="tarif_perkwh">Tarif per kWh (Rp)</label>
                        <input type="number" step="0.01" class="form-control @error('tarif_perkwh') is-invalid @enderror" id="tarif_perkwh" name="tarif_perkwh" value="{{ old('tarif_perkwh', $tarif->tarif_perkwh) }}" required min="0">
                        @error('tarif_perkwh')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-success">Perbarui</button>
                    <a href="{{ route('admin.tarifs.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
@endsection