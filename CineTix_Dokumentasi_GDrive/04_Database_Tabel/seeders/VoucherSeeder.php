<?php

namespace Database\Seeders;

use App\Models\Voucher;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class VoucherSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();
        $oneMonthLater = Carbon::now()->addMonth();

        $vouchers = [
            [
                'name' => 'Diskon Event 50%',
                'code' => 'EVENT50',
                'type' => 'percentage',
                'value' => 50,
                'min_purchase' => 100000,
                'max_discount' => 50000,
                'usage_limit' => 100,
                'valid_from' => $now,
                'valid_until' => $oneMonthLater,
                'description' => 'Diskon 50% untuk event tertentu, maksimal Rp 50.000',
            ],
            [
                'name' => 'Selamat Datang 25%',
                'code' => 'WELCOME25',
                'type' => 'percentage',
                'value' => 25,
                'min_purchase' => 50000,
                'max_discount' => 25000,
                'usage_limit' => 50,
                'valid_from' => $now,
                'valid_until' => $oneMonthLater,
                'description' => 'Diskon 25% untuk pengguna baru',
            ],
            [
                'name' => 'Diskon Flat Rp 20.000',
                'code' => 'FLAT20K',
                'type' => 'fixed',
                'value' => 20000,
                'min_purchase' => 100000,
                'max_discount' => null,
                'usage_limit' => 200,
                'valid_from' => $now,
                'valid_until' => $oneMonthLater,
                'description' => 'Diskon flat Rp 20.000 untuk pembelian minimal Rp 100.000',
            ],
            [
                'name' => 'Weekend Special 30%',
                'code' => 'WEEKEND30',
                'type' => 'percentage',
                'value' => 30,
                'min_purchase' => 75000,
                'max_discount' => 30000,
                'usage_limit' => 75,
                'valid_from' => $now,
                'valid_until' => $oneMonthLater,
                'description' => 'Diskon 30% khusus akhir pekan',
            ],
            [
                'name' => 'Member Exclusive 15%',
                'code' => 'MEMBER15',
                'type' => 'percentage',
                'value' => 15,
                'min_purchase' => 0,
                'max_discount' => 15000,
                'usage_limit' => 500,
                'valid_from' => $now,
                'valid_until' => Carbon::now()->addYear(),
                'description' => 'Diskon 15% untuk member, berlaku 1 tahun',
            ],
            [
                'name' => 'Flash Sale Rp 50.000',
                'code' => 'FLASH50K',
                'type' => 'fixed',
                'value' => 50000,
                'min_purchase' => 200000,
                'max_discount' => null,
                'usage_limit' => 20,
                'valid_from' => $now,
                'valid_until' => Carbon::now()->addWeek(),
                'description' => 'Diskon flash sale Rp 50.000, terbatas 20 pengguna',
            ],
        ];

        foreach ($vouchers as $voucher) {
            Voucher::updateOrCreate(
                ['code' => $voucher['code']],
                $voucher
            );
        }
    }
}
