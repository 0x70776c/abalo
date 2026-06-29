<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin User
        $adminId = \Illuminate\Support\Facades\DB::table('ab_user')->insertGetId([
            'ab_name' => 'admin',
            'ab_password' => \Illuminate\Support\Facades\Hash::make('admin'),
            'ab_mail' => 'admin@abalo.example.com',
        ]);

        // 2. Dummy Articles
        \Illuminate\Support\Facades\DB::table('ab_article')->insert([
            [
                'ab_name' => 'VW Käfer',
                'ab_price' => 800,
                'ab_description' => 'Ein klassischer VW Käfer in gutem Zustand.',
                'ab_creator_id' => $adminId,
                'ab_createdate' => now(),
            ],
            [
                'ab_name' => 'DeLorean DMC-12',
                'ab_price' => 3000,
                'ab_description' => 'Zurück in die Zukunft! Leichte Kratzer am Fluxkompensator.',
                'ab_creator_id' => $adminId,
                'ab_createdate' => now(),
            ],
            [
                'ab_name' => 'Toyota Supra',
                'ab_price' => 1525,
                'ab_description' => 'Fast and Furious Edition. Viel PS.',
                'ab_creator_id' => $adminId,
                'ab_createdate' => now(),
            ],
            [
                'ab_name' => 'Lotus Esprit S1',
                'ab_price' => 2550,
                'ab_description' => 'Bekannt aus James Bond. Kann nicht mehr tauchen.',
                'ab_creator_id' => $adminId,
                'ab_createdate' => now(),
            ],
        ]);
    }
}
