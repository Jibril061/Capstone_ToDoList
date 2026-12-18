<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@todolist.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        $user = User::firstOrCreate(
            ['email' => 'user@todolist.test'],
            [
                'name' => 'Pengguna Demo',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        Task::firstOrCreate(
            [
                'user_id' => $admin->id,
                'title' => 'Meninjau struktur project Laravel',
            ],
            [
                'description' => 'Memastikan routing, controller, model, dan Blade layout berjalan sesuai standar.',
                'due_date' => now()->addDays(2)->toDateString(),
                'is_completed' => true,
            ]
        );

        Task::firstOrCreate(
            [
                'user_id' => $user->id,
                'title' => 'Menyelesaikan laporan praktikum',
            ],
            [
                'description' => 'Menyiapkan dokumentasi tampilan sistem dan pengujian fitur aplikasi.',
                'due_date' => now()->addDays(4)->toDateString(),
                'is_completed' => false,
            ]
        );
    }
}

