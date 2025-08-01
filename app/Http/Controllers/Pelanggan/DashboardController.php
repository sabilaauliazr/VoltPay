<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Penggunaan;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use App\Models\Pelanggan;
use App\Models\Tarif;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use Debugbar; // Tambahkan ini untuk menggunakan Debugbar

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard pelanggan.
     */
    public function index()
    {
        $pelanggan = Auth::guard('pelanggan')->user();
        Debugbar::info('Pelanggan yang login:', $pelanggan->toArray()); // Debugbar: Informasi pelanggan yang login
        Debugbar::memory('Memori awal di index:', memory_get_usage(true)); // Debugbar: Memori awal

        // --- Logika untuk memastikan tagihan dibuat jika ada penggunaan yang belum ditagih ---
        Debugbar::startMeasure('unbilled_penggunaan_logic', 'Mencari penggunaan belum ditagih'); // Debugbar: Mulai ukur waktu
        $unbilledPenggunaans = Penggunaan::where('id_pelanggan', $pelanggan->id_pelanggan)
            ->whereDoesntHave('tagihan', function ($query) use ($pelanggan) {
                $query->where('id_pelanggan', $pelanggan->id_pelanggan);
            })
            ->orderBy('tahun')
            ->orderByRaw("FIELD(bulan, 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember')")
            ->get();
        Debugbar::stopMeasure('unbilled_penggunaan_logic'); // Debugbar: Akhiri ukur waktu
        Debugbar::info('Penggunaan belum ditagih ditemukan:', $unbilledPenggunaans->toArray()); // Debugbar: Penggunaan belum ditagih
        Debugbar::memory('Memori setelah fetch unbilled penggunaans:', memory_get_usage(true)); // Debugbar: Memori setelah fetch

        $dataToInsert = []; // Array untuk menampung data tagihan yang akan di-insert massal

        foreach ($unbilledPenggunaans as $penggunaan) {
            Debugbar::info('Memproses penggunaan:', $penggunaan->toArray()); // Debugbar: Penggunaan yang sedang diproses
            $tarifPerKwh = $penggunaan->pelanggan->tarif->tarif_perkwh ?? 0;
            if ($tarifPerKwh > 0) {
                $totalBayar = $penggunaan->jumlah_meter * $tarifPerKwh;
                Debugbar::info('Menghitung total bayar:', ['jumlah_meter' => $penggunaan->jumlah_meter, 'tarif_perkwh' => $tarifPerKwh, 'total_bayar' => $totalBayar]); // Debugbar: Perhitungan total bayar

                $dataToInsert[] = [ // Tambahkan data ke array
                    'id_penggunaan' => $penggunaan->id_penggunaan,
                    'id_pelanggan' => $pelanggan->id_pelanggan,
                    'bulan' => $penggunaan->bulan,
                    'tahun' => $penggunaan->tahun,
                    'jumlah_meter' => $penggunaan->jumlah_meter,
                    'status' => 'Belum Lunas',
                    'total_bayar' => $totalBayar,
                    'created_at' => now(), // Penting: Sertakan timestamps jika diaktifkan di model
                    'updated_at' => now(), // Penting: Sertakan timestamps jika diaktifkan di model
                ];
            } else {
                Debugbar::warning('Tarif per kWh tidak ditemukan atau nol untuk penggunaan ID:', $penggunaan->id_penggunaan); // Debugbar: Peringatan tarif nol
            }
        }

        // --- LOKASI YANG DIPERBAIKI ---
        // Blok ini harus berada di LUAR loop foreach
        if (!empty($dataToInsert)) {
            Debugbar::startMeasure('bulk_insert_tagihan', 'Melakukan bulk insert tagihan'); // Debugbar: Mulai ukur waktu bulk insert
            Tagihan::insert($dataToInsert); // Lakukan insert massal
            Debugbar::stopMeasure('bulk_insert_tagihan'); // Debugbar: Akhiri ukur waktu bulk insert
            Debugbar::info('Tagihan baru dibuat secara massal untuk pelanggan ID:', $pelanggan->id_pelanggan); // Debugbar: Tagihan dibuat
            Debugbar::memory('Memori setelah membuat tagihan massal:', memory_get_usage(true)); // Debugbar: Memori setelah create massal
        }
        // --- Akhir logika pembuatan tagihan otomatis ---

        Debugbar::startMeasure('riwayat_penggunaan_fetch', 'Mengambil riwayat penggunaan'); // Debugbar: Mulai ukur waktu
        $riwayatPenggunaan = Penggunaan::where('id_pelanggan', $pelanggan->id_pelanggan)
                                     ->latest()
                                     ->take(3)
                                     ->get();
        Debugbar::stopMeasure('riwayat_penggunaan_fetch'); // Debugbar: Akhiri ukur waktu
        Debugbar::info('Riwayat penggunaan:', $riwayatPenggunaan->toArray()); // Debugbar: Riwayat penggunaan
        Debugbar::memory('Memori setelah fetch riwayat penggunaan:', memory_get_usage(true)); // Debugbar: Memori setelah fetch

        // Logika untuk menentukan status tagihan bulan ini
        $currentMonth = Carbon::now()->translatedFormat('F');
        $currentYear = Carbon::now()->year;
        Debugbar::info('Bulan dan Tahun saat ini:', ['bulan' => $currentMonth, 'tahun' => $currentYear]); // Debugbar: Bulan dan tahun saat ini

        Debugbar::startMeasure('tagihan_bulan_ini_fetch', 'Mengambil tagihan bulan ini'); // Debugbar: Mulai ukur waktu
        $tagihanBulanIni = Tagihan::where('id_pelanggan', $pelanggan->id_pelanggan)
                                     ->where('bulan', $currentMonth)
                                     ->where('tahun', $currentYear)
                                     ->with('penggunaan.pelanggan.tarif')
                                     ->first();
        Debugbar::stopMeasure('tagihan_bulan_ini_fetch'); // Debugbar: Akhiri ukur waktu
        Debugbar::info('Tagihan bulan ini:', $tagihanBulanIni ? $tagihanBulanIni->toArray() : 'Tidak ditemukan'); // Debugbar: Tagihan bulan ini
        Debugbar::memory('Memori setelah fetch tagihan bulan ini:', memory_get_usage(true)); // Debugbar: Memori setelah fetch

        $statusTagihan = 'Tidak Ada Tagihan';
        $statusColor = 'secondary';
        $totalTagihanBulanIni = 0;

        if ($tagihanBulanIni) {
            if ($tagihanBulanIni->status === 'Lunas') {
                $statusTagihan = 'Lunas';
                $statusColor = 'success';
                $totalTagihanBulanIni = $tagihanBulanIni->total_bayar;
            } else { // Status Belum Lunas atau Menunggu Konfirmasi
                $statusTagihan = $tagihanBulanIni->status; // Bisa 'Belum Lunas' atau 'Menunggu Konfirmasi'
                $statusColor = 'warning';
                $totalTagihanBulanIni = $tagihanBulanIni->total_bayar;
            }
        }
        Debugbar::info('Status Tagihan Bulan Ini:', ['status' => $statusTagihan, 'total' => $totalTagihanBulanIni]); // Debugbar: Status tagihan bulan ini

        Debugbar::startMeasure('pembayarans_fetch', 'Mengambil riwayat pembayaran'); // Debugbar: Mulai ukur waktu
        $pembayarans = Pembayaran::where('id_pelanggan', $pelanggan->id_pelanggan)
                                     ->with('tagihan')
                                     ->latest()
                                     ->take(5)
                                     ->get();
        Debugbar::stopMeasure('pembayarans_fetch'); // Debugbar: Akhiri ukur waktu
        Debugbar::info('Riwayat pembayaran:', $pembayarans->toArray()); // Debugbar: Riwayat pembayaran
        Debugbar::memory('Memori setelah fetch pembayaran:', memory_get_usage(true)); // Debugbar: Memori setelah fetch

        Debugbar::startMeasure('unread_notifications_count_fetch', 'Menghitung notifikasi belum dibaca'); // Debugbar: Mulai ukur waktu
        $unreadNotificationsCount = Tagihan::where('id_pelanggan', $pelanggan->id_pelanggan)
                                           ->where('status', 'Belum Lunas')
                                           ->count();
        Debugbar::stopMeasure('unread_notifications_count_fetch'); // Debugbar: Akhiri ukur waktu
        Debugbar::info('Jumlah notifikasi belum dibaca:', $unreadNotificationsCount); // Debugbar: Jumlah notifikasi

        $today = Carbon::now();
        // Cek apakah ada tagihan belum lunas untuk bulan ini untuk notifikasi
        Debugbar::startMeasure('check_unpaid_bill_notification', 'Memeriksa notifikasi tagihan belum lunas'); // Debugbar: Mulai ukur waktu
        $tagihanBelumLunasBulanIni = Tagihan::where('id_pelanggan', $pelanggan->id_pelanggan)
                                             ->where('bulan', $currentMonth)
                                             ->where('tahun', $currentYear)
                                             ->where('status', 'Belum Lunas')
                                             ->first();
        Debugbar::stopMeasure('check_unpaid_bill_notification'); // Debugbar: Akhiri ukur waktu

        if ($today->day == 1 && $tagihanBelumLunasBulanIni) {
            Session::flash('notification', 'Pengingat: Tagihan Anda untuk bulan ' . $today->translatedFormat('F') . ' akan segera jatuh tempo. Segera lakukan pembayaran!');
            Debugbar::info('Notifikasi flash disetel: Pengingat tagihan jatuh tempo.'); // Debugbar: Notifikasi disetel
        }
        Debugbar::memory('Memori sebelum return view:', memory_get_usage(true)); // Debugbar: Memori sebelum return

        return view('pelanggan.dashboard', compact(
            'pelanggan',
            'riwayatPenggunaan',
            'tagihanBulanIni', // Ini akan berisi tagihan bulan ini (lunas/belum lunas) atau null
            'statusTagihan',
            'statusColor',
            'totalTagihanBulanIni',
            'pembayarans',
            'unreadNotificationsCount'
        ));
    }

    public function cekTagihanForm()
    {
        Debugbar::info('Mengakses form cek tagihan.'); // Debugbar: Akses form cek tagihan
        Debugbar::memory('Memori di cekTagihanForm:', memory_get_usage(true)); // Debugbar: Memori
        return view('pelanggan.cek_tagihan_form');
    }

    public function cekTagihan(Request $request)
    {
        Debugbar::info('Memulai cekTagihan. Request data:', $request->all()); // Debugbar: Request data cek tagihan
        Debugbar::memory('Memori awal di cekTagihan:', memory_get_usage(true)); // Debugbar: Memori awal
        $request->validate([
            'nomor_kwh' => 'required|string',
        ]);

        $pelanggan = Auth::guard('pelanggan')->user();
        Debugbar::info('Pelanggan yang login:', $pelanggan->toArray()); // Debugbar: Pelanggan yang login di cekTagihan

        if ($pelanggan->nomor_kwh !== $request->nomor_kwh) {
            Debugbar::warning('Nomor KWH tidak sesuai dengan akun pelanggan.'); // Debugbar: Peringatan KWH tidak sesuai
            return response()->json(['success' => false, 'message' => 'Nomor KWH tidak sesuai dengan akun Anda.'], 403);
        }

        Debugbar::startMeasure('tagihan_cek_fetch', 'Mengambil tagihan untuk cek'); // Debugbar: Mulai ukur waktu
        $tagihan = Tagihan::where('id_pelanggan', $pelanggan->id_pelanggan)
                            // HANYA mencari tagihan yang BELUM LUNAS atau MENUNGGU KONFIRMASI
                            ->whereIn('status', ['Belum Lunas', 'Menunggu Konfirmasi'])
                            ->orderBy('tahun')
                            ->orderByRaw("FIELD(bulan, 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember')")
                            ->with('penggunaan.pelanggan.tarif')
                            ->first();
        Debugbar::stopMeasure('tagihan_cek_fetch'); // Debugbar: Akhiri ukur waktu
        Debugbar::info('Hasil pencarian tagihan di cekTagihan:', $tagihan ? $tagihan->toArray() : 'Tidak ditemukan'); // Debugbar: Hasil pencarian tagihan
        Debugbar::memory('Memori setelah fetch tagihan di cekTagihan:', memory_get_usage(true)); // Debugbar: Memori setelah fetch

        if ($tagihan) {
            $biayaAdmin = 2500;
            $totalHarusDibayar = $tagihan->total_bayar + $biayaAdmin;
            Debugbar::info('Tagihan ditemukan. Detail:', ['biaya_admin' => $biayaAdmin, 'total_harus_dibayar' => $totalHarusDibayar]); // Debugbar: Detail tagihan ditemukan
            Debugbar::memory('Memori sebelum return response JSON di cekTagihan:', memory_get_usage(true)); // Debugbar: Memori sebelum return

            return response()->json([
                'success' => true,
                'pelanggan' => $pelanggan,
                'tagihan' => $tagihan,
                'biaya_admin' => $biayaAdmin,
                'total_harus_dibayar' => $totalHarusDibayar
            ]);
        } else {
            // Jika tidak ada tagihan belum lunas, cek apakah ada tagihan LUNAS untuk bulan ini
            $currentMonth = Carbon::now()->translatedFormat('F');
            $currentYear = Carbon::now()->year;
            Debugbar::startMeasure('lunas_tagihan_cek', 'Memeriksa tagihan lunas bulan ini'); // Debugbar: Mulai ukur waktu
            $lunasTagihanCurrentMonth = Tagihan::where('id_pelanggan', $pelanggan->id_pelanggan)
                                               ->where('bulan', $currentMonth)
                                               ->where('tahun', $currentYear)
                                               ->where('status', 'Lunas')
                                               ->first();
            Debugbar::stopMeasure('lunas_tagihan_cek'); // Debugbar: Akhiri ukur waktu

            if ($lunasTagihanCurrentMonth) {
                Debugbar::info('Tagihan bulan ini sudah lunas.'); // Debugbar: Tagihan lunas
                return response()->json(['success' => false, 'message' => 'Tagihan Anda untuk bulan ' . $currentMonth . ' ' . $currentYear . ' sudah lunas.'], 404);
            }
            Debugbar::info('Tidak ada tagihan yang belum lunas untuk Nomor KWH ini.'); // Debugbar: Tidak ada tagihan belum lunas
            return response()->json(['success' => false, 'message' => 'Tidak ada tagihan yang belum lunas untuk Nomor KWH ini.'], 404);
        }
    }

    public function bayarTagihan(Request $request)
    {
        Debugbar::info('Memulai bayarTagihan. Request data:', $request->all()); // Debugbar: Request data bayar tagihan
        Debugbar::memory('Memori awal di bayarTagihan:', memory_get_usage(true)); // Debugbar: Memori awal
        $request->validate([
            'id_tagihan' => 'required|exists:tagihan,id_tagihan',
            'jumlah_bayar_final' => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|string',
        ]);

        $tagihan = Tagihan::find($request->id_tagihan);
        Debugbar::info('Tagihan yang akan dibayar:', $tagihan ? $tagihan->toArray() : 'Tidak ditemukan'); // Debugbar: Tagihan yang akan dibayar

        if (!$tagihan || $tagihan->status === 'Lunas' || $tagihan->status === 'Dikonfirmasi') {
            Debugbar::error('Gagal memproses pembayaran: Tagihan tidak ditemukan atau sudah lunas/dikonfirmasi.'); // Debugbar: Error pembayaran
            return redirect()->back()->with('error', 'Tagihan tidak ditemukan atau sudah lunas/menunggu konfirmasi.');
        }

        try {
            Debugbar::startMeasure('create_pembayaran_record', 'Membuat record pembayaran'); // Debugbar: Mulai ukur waktu
            Pembayaran::create([
                'id_tagihan' => $tagihan->id_tagihan,
                'id_pelanggan' => $tagihan->id_pelanggan,
                'tanggal_bayar' => Carbon::now(),
                'bulan_bayar' => $tagihan->bulan,
                'tahun_bayar' => $tagihan->tahun,
                'jumlah_bayar' => $tagihan->total_bayar,
                'biaya_admin' => 2500,
                'total_bayar' => $request->jumlah_bayar_final,
                'status' => 'Menunggu Konfirmasi',
                'bukti_pembayaran' => null, // Bukti pembayaran biasanya diupload terpisah atau setelah ini
                'metode_pembayaran' => $request->metode_pembayaran,
            ]);
            Debugbar::stopMeasure('create_pembayaran_record'); // Debugbar: Akhiri ukur waktu
            Debugbar::info('Record pembayaran berhasil dibuat.'); // Debugbar: Record pembayaran dibuat
            Debugbar::memory('Memori setelah membuat record pembayaran:', memory_get_usage(true)); // Debugbar: Memori setelah create

            // Ubah status tagihan menjadi 'Menunggu Konfirmasi' setelah pembayaran diajukan
            $tagihan->status = 'Menunggu Konfirmasi';
            $tagihan->save();
            Debugbar::info('Status tagihan diperbarui menjadi Menunggu Konfirmasi.'); // Debugbar: Status tagihan diupdate
            Debugbar::memory('Memori setelah update status tagihan:', memory_get_usage(true)); // Debugbar: Memori setelah update

            return redirect()->route('pelanggan.dashboard')->with('success', 'Pembayaran Anda berhasil diajukan. Menunggu konfirmasi admin.');
        } catch (\Exception $e) {
            Debugbar::error('Gagal memproses pembayaran (Exception):', $e->getMessage()); // Debugbar: Exception pembayaran
            return redirect()->back()->with('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
        }
    }

    public function riwayatPenggunaan()
    {
        $pelanggan = Auth::guard('pelanggan')->user();
        Debugbar::info('Mengakses riwayat penggunaan. Pelanggan ID:', $pelanggan->id_pelanggan); // Debugbar: Akses riwayat penggunaan
        Debugbar::memory('Memori awal di riwayatPenggunaan:', memory_get_usage(true)); // Debugbar: Memori awal
        $penggunaans = Penggunaan::where('id_pelanggan', $pelanggan->id_pelanggan)
                                     ->latest()
                                     ->paginate(10);
        Debugbar::info('Data riwayat penggunaan:', $penggunaans->toArray()); // Debugbar: Data riwayat penggunaan
        Debugbar::memory('Memori setelah fetch riwayat penggunaan:', memory_get_usage(true)); // Debugbar: Memori setelah fetch
        return view('pelanggan.penggunaan.index', compact('penggunaans'));
    }

    public function riwayatPembayaran()
    {
        $pelanggan = Auth::guard('pelanggan')->user();
        Debugbar::info('Mengakses riwayat pembayaran. Pelanggan ID:', $pelanggan->id_pelanggan); // Debugbar: Akses riwayat pembayaran
        Debugbar::memory('Memori awal di riwayatPembayaran:', memory_get_usage(true)); // Debugbar: Memori awal
        $pembayarans = Pembayaran::where('id_pelanggan', $pelanggan->id_pelanggan)
                                     ->with('tagihan')
                                     ->latest()
                                     ->paginate(10);
        Debugbar::info('Data riwayat pembayaran:', $pembayarans->toArray()); // Debugbar: Data riwayat pembayaran
        Debugbar::memory('Memori setelah fetch riwayat pembayaran:', memory_get_usage(true)); // Debugbar: Memori setelah fetch
        return view('pelanggan.pembayaran.index', compact('pembayarans'));
    }
}
