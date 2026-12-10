<?php

namespace Database\Seeders;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Demo data: one admin, one normal user and a few payments.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@test.com'],
            ['name' => 'Admin User', 'password' => '12345678', 'role' => 'admin']
        );

        User::updateOrCreate(
            ['email' => 'user@test.com'],
            ['name' => 'Normal User', 'password' => '12345678', 'role' => 'user']
        );

        $payments = [
            ['control_no' => '991100000001', 'amount' => 150000, 'payer_name' => 'Asha Juma',  'payer_phone' => '0712000001'],
            ['control_no' => '991100000002', 'amount' => 45000,  'payer_name' => 'John Mrema', 'payer_phone' => '0754000002'],
            ['control_no' => '991100000003', 'amount' => 230000, 'payer_name' => 'Neema Ally', 'payer_phone' => '0688000003'],
        ];

        foreach ($payments as $p) {
            Payment::updateOrCreate(['control_no' => $p['control_no']], $p);
        }
    }
}
