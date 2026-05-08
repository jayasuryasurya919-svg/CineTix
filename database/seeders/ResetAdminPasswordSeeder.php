<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ResetAdminPasswordSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Admin::first();
        
        if ($admin) {
            echo "Admin found with email: " . $admin->email . "\n";
            $admin->password = Hash::make('admin123');
            $admin->save();
            echo "Password admin berhasil direset ke: admin123\n";
        } else {
            echo "Admin tidak ditemukan\n";
        }
    }
}
