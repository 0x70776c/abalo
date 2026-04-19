<?php
//cleanup
//php artisan db:seed --class=UserMassDataSeeder
//php artisan migrate:fresh
//php artisan db:seed --class=DevelopmentData

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserMassDataSeeder extends Seeder
{
    public function run(): void
    {
        // Löscht User UND abhängige Artikel, und setzt die ID-Zähler zurück. dies inklusive der Faker Lib war Quelle : Gemini AI
        $this->command->warn('cleaning');
        DB::statement('TRUNCATE ab_user RESTART IDENTITY CASCADE');

        $this->command->info('Erzeuge 10.000 User...');

        $users = [];
        $batchSize = 1000;

        for ($i = 1; $i <= 10000; $i++) {
            $users[] = [
                'ab_name'     => fake()->unique()->userName(),
                'ab_password' => 'testpwd',
                'ab_mail'     => fake()->unique()->safeEmail(),
            ];

            if ($i % $batchSize === 0) {
                DB::table('ab_user')->insert($users);
                $users = [];
                $this->command->comment("$i User eingefügt...");
            }
        }

        $this->command->info('Fertig! 10.000 User sind in der DB.');
    }
}
