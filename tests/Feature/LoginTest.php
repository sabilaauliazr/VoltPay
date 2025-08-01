<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Level;
use Illuminate\Support\Facades\Hash;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test untuk memastikan admin bisa login dengan kredensial yang benar.
     * Menggunakan username: admin@voltpay dan password: rahasia123
     *
     * @return void
     */
    public function test_admin_can_login()
    {
        // 1. Persiapan data: Buat level 'Admin' jika belum ada
        $levelAdmin = Level::firstOrCreate(
            ['nama_level' => 'Admin'],
            ['id_level' => 1]
        );

        // 2. Persiapan data: Buat user admin dengan kredensial yang ditentukan
        $user = User::factory()->create([
            'nama_admin' => 'Admin VoltPay',
            'username' => 'admin@voltpay',
            'password' => Hash::make('rahasia123'),
            'id_level' => 1,
        ]);

        // 3. Lakukan request POST ke endpoint login dengan kredensial yang benar
        // KOREKSI PENTING DI SINI: Ubah '/login' menjadi '/admin/login'
        $response = $this->post('/admin/login', [
            'username' => 'admin@voltpay',
            'password' => 'rahasia123',
        ]);

        // 4. Assertions:
        // Cek apakah user diarahkan ke dashboard setelah login berhasil
        $response->assertRedirect('/admin/dashboard');

        // Cek apakah user sudah terautentikasi
        $this->assertAuthenticatedAs($user, 'admin');
    }
}
