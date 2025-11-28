<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Costume;
use App\Models\Transaction;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Hapus komentar pada baris di bawah jika Anda ingin membersihkan data user setiap kali seeding
        // User::truncate();
        // Category::truncate();
        // Costume::truncate();
        // Transaction::truncate();

        // 1. Buat User Admin
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'), // password
        ]);

        // 2. Buat 10 User acak
        $users = User::factory(10)->create();

        // 3. Buat beberapa Kategori
        $categories = Category::factory()->createMany([
            ['name' => 'Superhero', 'slug' => 'superhero'],
            ['name' => 'Anime', 'slug' => 'anime'],
            ['name' => 'Horror', 'slug' => 'horror'],
            ['name' => 'Fantasy', 'slug' => 'fantasy'],
            ['name' => 'Historical', 'slug' => 'historical'],
        ]);

        // 4. Buat 50 Kostum
        $costumes = Costume::factory(50)->make()->each(function ($costume) use ($categories) {
            $costume->category_id = $categories->random()->id;
            $costume->save();
        });

        // 5. Buat 100 Transaksi
        Transaction::factory(100)->make()->each(function ($transaction) use ($users, $costumes) {
            $transaction->user_id = $users->random()->id;
            $transaction->costume_id = $costumes->random()->id;
            $transaction->save();
        });
    }
}