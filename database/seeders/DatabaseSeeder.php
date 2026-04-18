<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use DateTime;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'koeng',
        //     'email' => 'koeng@example.com',
        //     'password' => Hash::make('12345678'),
        //     'uuid' => Str::uuid(),
        //     'created_at' => Carbon::now(),
        //     'updated_at' => Carbon::now(),
        //     'email_verified_at' => Carbon::now()
        // ]);

        // for ($i = 0; $i < 40; $i++) {
        //     DB::table('categories')->insert(
        //         [
        //             'name' => 'category '.($i + 1),
        //             'user_id' => 1,
        //             'uuid' => Str::uuid(),
        //             'created_at' => Carbon::now(),
        //             'updated_at' => Carbon::now(),
        //         ]
        //     );
        // }
    }
}
