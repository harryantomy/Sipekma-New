<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
  /**
   * Seed the application's database.
   */
  public function run(): void
  {
    // Buat user testing
    if (!User::where('email', 'admin@example.com')->exists()) {
      User::create([
        'username' => 'admin',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'),
        'role_id' => 1, // Default role ID (wajib diisi)
        'prodi_id' => null, // Nullable
      ]);
    }
  }
}
