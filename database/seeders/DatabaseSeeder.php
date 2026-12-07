<?php
namespace Database\Seeders;

use App\Models\Layanan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin', 'email' => 'admin@laundry', 'password' => Hash::make('admin123'), 'role' => 'admin']);
        User::create(['name' => 'Kasir', 'email' => 'kasir@laundry', 'password' => Hash::make('kasir123'), 'role' => 'kasir']);

        Layanan::create(['nama_layanan' => 'Reguler',    'harga_per_kg' => 7000,  'estimasi' => '3-4 hari']);
        Layanan::create(['nama_layanan' => 'Ekspres',    'harga_per_kg' => 12000, 'estimasi' => '1-2 hari']);
        Layanan::create(['nama_layanan' => 'Superkilat', 'harga_per_kg' => 25000, 'estimasi' => '5 jam selesai']);
    }
}