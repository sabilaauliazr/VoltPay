<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->call(function () {
        // Logika untuk mengirim pengingat tagihan
        $today = \Carbon\Carbon::now();
        if ($today->day == 1) {
            $tagihansBelumLunas = \App\Models\Tagihan::where('status', 'Belum Lunas')
                ->where('bulan', $today->format('F'))
                ->where('tahun', $today->year)
                ->get();

            foreach ($tagihansBelumLunas as $tagihan) {
                // Kirim notifikasi ke pelanggan terkait tagihan ini
                // Contoh: $tagihan->pelanggan->notify(new \App\Notifications\BillReminder($tagihan));
                // Anda perlu membuat notifikasi dan mengkonfigurasi sistem notifikasi Laravel
            }
        }
    })->dailyAt('08:00'); // Jalankan setiap hari pukul 08:00
}

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
