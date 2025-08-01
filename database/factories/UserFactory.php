<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Level; // Pastikan Anda mengimpor model Level
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash; // Penting untuk Hash::make()

class UserFactory extends Factory
{
    /**
     * Nama model yang sesuai dengan factory ini.
     *
     * @var string
     */
    protected $model = User::class;

    /**
     * Mendefinisikan status default model.
     * Ini adalah definisi kolom-kolom yang akan diisi saat membuat user.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'username' => $this->faker->unique()->userName,
            'password' => Hash::make('password'), 
            'nama_admin' => $this->faker->name,
            'id_level' => Level::factory(), 
            'remember_token' => Str::random(10),
            
        ];
    }
}