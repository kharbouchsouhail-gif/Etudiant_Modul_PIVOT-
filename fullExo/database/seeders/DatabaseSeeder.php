<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Etudiant;
use App\Models\Modul;
use Illuminate\Database\Seeder;
use PhpParser\Node\Expr\AssignOp\Mod;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $etudiant = Etudiant::factory()->count(10)->create();
        $modules = Modul::factory()->count(4)->create();

        foreach ($etudiant as $student) {
            $student->modul()->attach(
                $modules->random(3)->pluck('id')
                // recuperation d un ID dun module aleatoiore et associer a elent de collocation
            );

        }

    }
}
