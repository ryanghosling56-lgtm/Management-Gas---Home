<?php

namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.s
     */
    public function run(): void
    {
       $this->call([
            UserSeeder::class,
            ProdukSeeder::class,
        ]);

        $this->command->newLine();
        $this->command->info('Database seeding completed successfully.');
        $this->command->table(['Seeder', 'Status'], [
            ['UserSeeder', '✅ Success'],
            ['ProdukSeeder', '✅ Success'],
        ]);

    }
}
