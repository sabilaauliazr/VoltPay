<?php

namespace Database\Factories;

use App\Models\Level;
use Illuminate\Database\Eloquent\Factories\Factory;

class LevelFactory extends Factory
{
    /**
     * Nama model yang sesuai dengan factory ini.
     *
     * @var string
     */
    protected $model = Level::class;

    /**
     * Mendefinisikan status default model.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Contoh definisi: membuat nama level unik
            'nama_level' => $this->faker->unique()->word(),
        ];
    }

    /**
     * Menunjukkan bahwa level adalah level admin.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function admin()
    {
        return $this->state(function (array $attributes) {
            return [
                'nama_level' => 'Admin',
            ];
        });
    }

    /**
     * Menunjukkan bahwa level adalah level pelanggan.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function pelanggan()
    {
        return $this->state(function (array $attributes) {
            return [
                'nama_level' => 'Pelanggan',
            ];
        });
    }
}
