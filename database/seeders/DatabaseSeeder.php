<?php

namespace Database\Seeders;

use App\Models\Biodata;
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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $biodatas = [
            [
                'name' => 'Rizki Eka Prasodjo',
                'nim' => '12.11.5866',
                'description' => 'Merupakan master dari tim ini dengan tugas membuat front-end dan mengirimkannya ke grup.',
            ],
            [
                'name' => 'Andi Agus Salim',
                'nim' => '12.11.6018',
                'description' => 'Merupakan pegawai dan mempunyai tugas mengerjakan back-end pada UTS ini.',
            ],
        ];

        foreach ($biodatas as $biodata) {
            Biodata::query()->firstOrCreate(
                ['nim' => $biodata['nim']],
                $biodata,
            );
        }
    }
}
