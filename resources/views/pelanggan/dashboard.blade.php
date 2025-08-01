@extends('layouts.app')

@section('title', 'Dashboard Pelanggan')

@section('content')
<div class="container-fluid">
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
    @if (Session::has('notification'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            {{ Session::get('notification') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <h1 class="mb-4">Selamat Datang, {{ $pelanggan->nama_pelanggan }}! 👋</h1>
    <p class="lead">Kelola tagihan listrik Anda dengan mudah di sini.</p>

    <div class="row">
        {{-- Card Dashboard --}}
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100" style="border-left: 5px solid #007bff;">
                <div class="card-body">
                    <h4 class="card-title"><i class="fas fa-tachometer-alt"></i> Dashboard</h4>
                    <p class="card-text">Informasi umum akun Anda.</p>
                    <hr>
                    <p class="card-text"><strong>Nomor KWH:</strong> {{ $pelanggan->nomor_kwh }}</p>
                    <p class="card-text"><strong>Alamat:</strong> {{ $pelanggan->alamat }}</p>
                    <p class="card-text"><strong>Username:</strong> {{ $pelanggan->username }}</p>
                    <hr>
                    <div class="alert alert-info small mt-3" role="alert">
                        <strong>Informasi Penting:</strong> Pembayaran Anda akan dikonfirmasi oleh admin dalam waktu **1x24 jam kerja** setelah Anda melakukan pembayaran. Mohon bersabar.
                    </div>
                </div>
            </div>
        </div>

        {{-- Card Tagihan Saya --}}
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100" style="border-left: 5px solid #ffc107;">
                <div class="card-body">
                    <h4 class="card-title"><i class="fas fa-file-invoice"></i> Tagihan Saya</h4>
                    <p class="card-text">Pembayaran tagihan dan status terkini.</p>
                    <hr>
                    <form id="formCekTagihan">
                        @csrf
                        <div class="form-group">
                            <label for="nomor_kwh_bayar">Masukkan Nomor KWH Anda:</label>
                            <input type="text" class="form-control" id="nomor_kwh_bayar" name="nomor_kwh" placeholder="Contoh: 8901234567" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Cek Tagihan</button>
                    </form>

                    <div id="infoTagihan" class="mt-3" style="display: none;">
                        <hr>
                        <h5>Detail Tagihan Belum Lunas:</h5>
                        <p>Bulan Tagih: <span id="bulanTagih"></span> <span id="tahunTagih"></span></p>
                        <p>Jumlah Meter: <span id="jumlahMeter"></span> kWh</p>
                        <p>Total Tagihan Pokok: Rp <span id="totalTagihanPokok"></span></p>
                        <p>Biaya Admin: Rp <span id="biayaAdmin"></span></p>
                        <h5 class="text-danger">Total yang Harus Dibayar: <strong class="text-success">Rp <span id="totalHarusDibayar"></span></strong></h5>
                        <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#bayarTagihanModalCekTagihan">Bayar Sekarang</button>
                        <input type="hidden" name="id_tagihan" id="idTagihanHidden">
                        <input type="hidden" name="jumlah_bayar_final" id="jumlahBayarFinalHidden">
                    </div>
                    <div id="noTagihan" class="alert alert-info mt-3" style="display: none;">
                        {{-- Pesan akan diisi oleh JS --}}
                    </div>

                    <hr class="mt-4">
                    <h6>Status Tagihan Bulan Ini:</h6>
                    <p>
                        <span class="badge badge-{{ $statusColor }} p-2">{{ $statusTagihan }}</span>
                    </p>
                    @if ($statusTagihan === 'Belum Lunas' || $statusTagihan === 'Menunggu Konfirmasi')
                        <p class="card-text small">Jumlah Tagihan: <strong>Rp {{ number_format($totalTagihanBulanIni, 0, ',', '.') }}</strong></p>
                        <button type="button" class="btn btn-success btn-sm mt-2" data-toggle="modal" data-target="#bayarTagihanModalStatus">Bayar Sekarang</button>
                    @elseif ($statusTagihan === 'Lunas')
                        <p class="card-text text-success small">🎉 Tagihan Anda untuk bulan ini sudah lunas.</p>
                    @else
                        <p class="card-text text-muted small">Tidak ada tagihan untuk bulan ini.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Card Riwayat Pembayaran --}}
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100" style="border-left: 5px solid #28a745;">
                <div class="card-body">
                    <h4 class="card-title"><i class="fas fa-receipt"></i> Riwayat Pembayaran</h4>
                    <p class="card-text">Catatan lengkap transaksi pembayaran Anda.</p>
                    <hr>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Bulan/Tahun</th>
                                    <th>Jumlah Bayar</th>
                                    <th>Tgl Bayar</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pembayarans as $pembayaran)
                                    <tr>
                                        <td>{{ $pembayaran->id_pembayaran }}</td>
                                        <td>{{ $pembayaran->tagihan->bulan ?? 'N/A' }}/{{ $pembayaran->tagihan->tahun ?? 'N/A' }}</td>
                                        <td>Rp {{ number_format($pembayaran->jumlah_bayar + $pembayaran->biaya_admin, 0, ',', '.') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d/m/Y') }}</td>
                                        <td>
                                            @if ($pembayaran->status == 'Dikonfirmasi')
                                                <span class="badge badge-success">Lunas</span>
                                            @else
                                                <span class="badge badge-warning">Menunggu</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center">Tidak ada riwayat pembayaran.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card Riwayat Penggunaan --}}
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100" style="border-left: 5px solid #17a2b8;">
                <div class="card-body">
                    <h4 class="card-title"><i class="fas fa-bolt"></i> Riwayat Penggunaan</h4>
                    <p class="card-text">Informasi tarif dan catatan penggunaan listrik Anda.</p>
                    <hr>
                    <p class="card-text small"><strong>Daya Anda:</strong> {{ $pelanggan->tarif->daya ?? 'N/A' }} VA</p>
                    <p class="card-text small"><strong>Tarif per KWH:</strong> Rp {{ number_format($pelanggan->tarif->tarif_perkwh ?? 0, 0, ',', '.') }}</p>
                    <hr>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Bulan/Tahun</th>
                                    <th>Jumlah Meter (kWh)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($riwayatPenggunaan as $penggunaan)
                                    <tr>
                                        <td>{{ $penggunaan->id_penggunaan }}</td>
                                        <td>{{ $penggunaan->bulan }}/{{ $penggunaan->tahun }}</td>
                                        <td>{{ $penggunaan->jumlah_meter }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center">Tidak ada riwayat penggunaan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Bayar Tagihan (dari Cek Tagihan) --}}
    <div class="modal fade" id="bayarTagihanModalCekTagihan" tabindex="-1" role="dialog" aria-labelledby="bayarTagihanModalCekTagihanLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="formBayarTagihanCekTagihan" action="{{ route('pelanggan.bayar_tagihan') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="bayarTagihanModalCekTagihanLabel">Konfirmasi Pembayaran</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Anda akan membayar tagihan untuk:</p>
                        <p>Bulan: <strong id="modal_bulan_tagih_cek"></strong></p>
                        <p>Tahun: <strong id="modal_tahun_tagih_cek"></strong></p>
                        <p>Total Tagihan: <strong id="modal_total_harus_dibayar_cek"></strong></p>
                        <div class="form-group mt-3">
                            <label for="modal_metode_pembayaran_cek">Pilih Metode Pembayaran:</label>
                            <select class="form-control" id="modal_metode_pembayaran_cek" name="metode_pembayaran" required>
                                <option value="">-- Pilih Metode --</option>
                                <option value="Transfer Bank">Transfer Bank</option>
                                <option value="E-Wallet">E-Wallet</option>
                                <option value="Minimarket">Minimarket</option>
                            </select>
                        </div>
                        <input type="hidden" name="id_tagihan" id="modal_id_tagihan_cek">
                        <input type="hidden" name="jumlah_bayar_final" id="modal_jumlah_bayar_final_cek">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Bayar Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Bayar Tagihan (dari Status Tagihan) --}}
    <div class="modal fade" id="bayarTagihanModalStatus" tabindex="-1" role="dialog" aria-labelledby="bayarTagihanModalStatusLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="formBayarTagihanStatus" action="{{ route('pelanggan.bayar_tagihan') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="bayarTagihanModalStatusLabel">Konfirmasi Pembayaran</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Anda akan membayar tagihan bulan ini sejumlah:</p>
                        <h4><strong class="text-danger" id="modal_total_harus_dibayar_status"></strong></h4>
                        <div class="form-group mt-3">
                            <label for="modal_metode_pembayaran_status">Pilih Metode Pembayaran:</label>
                            <select class="form-control" id="modal_metode_pembayaran_status" name="metode_pembayaran" required>
                                <option value="">-- Pilih Metode --</option>
                                <option value="Transfer Bank">Transfer Bank</option>
                                <option value="E-Wallet">E-Wallet</option>
                                <option value="Minimarket">Minimarket</option>
                            </select>
                        </div>
                        <input type="hidden" name="id_tagihan" id="modal_id_tagihan_status">
                        <input type="hidden" name="jumlah_bayar_final" id="modal_jumlah_bayar_final_status">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Bayar Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        transition: transform .2s; /* Efek hover sederhana */
    }

    .card:hover {
        transform: scale(1.02);
    }
</style>

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // AJAX untuk Cek Tagihan
        $('#formCekTagihan').submit(function(e) {
            e.preventDefault();
            var nomorKwh = $('#nomor_kwh_bayar').val();
            $('#infoTagihan').hide();
            $('#noTagihan').hide();
            $('#noTagihan').removeClass('alert-success alert-danger').addClass('alert-info'); // Reset alert class

            $.ajax({
                url: "{{ route('pelanggan.cek_tagihan') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    nomor_kwh: nomorKwh
                },
                success: function(response) {
                    if (response.success) {
                        var tagihan = response.tagihan;
                        var biayaAdmin = response.biaya_admin;
                        var totalHarusDibayar = response.total_harus_dibayar;

                        $('#bulanTagih').text(tagihan.bulan);
                        $('#tahunTagih').text(tagihan.tahun);
                        $('#jumlahMeter').text(tagihan.jumlah_meter);
                        $('#totalTagihanPokok').text(new Intl.NumberFormat('id-ID').format(tagihan.total_bayar));
                        $('#biayaAdmin').text(new Intl.NumberFormat('id-ID').format(biayaAdmin));
                        $('#totalHarusDibayar').text(new Intl.NumberFormat('id-ID').format(totalHarusDibayar));

                        $('#modal_bulan_tagih_cek').text(tagihan.bulan);
                        $('#modal_tahun_tagih_cek').text(tagihan.tahun);
                        $('#modal_total_harus_dibayar_cek').text('Rp ' + new Intl.NumberFormat('id-ID').format(totalHarusDibayar));
                        $('#modal_id_tagihan_cek').val(tagihan.id_tagihan);
                        $('#modal_jumlah_bayar_final_cek').val(totalHarusDibayar);

                        $('#idTagihanHidden').val(tagihan.id_tagihan);
                        $('#jumlahBayarFinalHidden').val(totalHarusDibayar);

                        $('#infoTagihan').show();
                    } else {
                        $('#noTagihan').text(response.message).show();
                        $('#noTagihan').removeClass('alert-info').addClass('alert-danger');
                    }
                },
                error: function(xhr) {
                    var errorMessage = 'Terjadi kesalahan. Silakan coba lagi.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    $('#noTagihan').text(errorMessage).show();
                    $('#noTagihan').removeClass('alert-info').addClass('alert-danger');
                }
            });
        });

        // Mengisi modal pembayaran dari Status Tagihan Bulan Ini
        $('[data-target="#bayarTagihanModalStatus"]').click(function() {
            var tagihanBulanIni = @json($tagihanBulanIni);
            if (tagihanBulanIni && (tagihanBulanIni.status === 'Belum Lunas' || tagihanBulanIni.status === 'Menunggu Konfirmasi')) {
                var biayaAdmin = 2500;
                var totalHarusDibayar = tagihanBulanIni.total_bayar + biayaAdmin;
                $('#modal_total_harus_dibayar_status').text('Rp ' + new Intl.NumberFormat('id-ID').format(totalHarusDibayar));
                $('#modal_id_tagihan_status').val(tagihanBulanIni.id_tagihan);
                $('#modal_jumlah_bayar_final_status').val(totalHarusDibayar);
            } else {
                alert('Tidak ada tagihan yang perlu dibayar saat ini atau tagihan sudah lunas.');
                $('#bayarTagihanModalStatus').modal('hide');
            }
        });
    });
</script>
@endpush