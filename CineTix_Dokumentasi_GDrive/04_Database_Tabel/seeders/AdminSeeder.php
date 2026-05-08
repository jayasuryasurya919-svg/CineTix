<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        
        $email = env('ADMIN_SEED_EMAIL', 'admin@cinetix.test');
        $password = env('ADMIN_SEED_PASSWORD', 'Admin12345!');
        $hasOwner = Admin::query()->where('is_owner', true)->exists();
        $makeOwner = !$hasOwner;

        Admin::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Admin CineTix',
                'password' => Hash::make($password),
                'is_owner' => $makeOwner,
                'is_approved' => true,
                'approved_at' => now(),
                'approved_by' => null,
                'rejected_at' => null,
                'approval_note' => null,
            ]
        );
    }
}

