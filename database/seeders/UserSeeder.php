<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Baza jadvalini to'ldirish.
     *
     * @return void
     */
    public function run()
    {
        // Admin foydalanuvchi
        User::factory()->admin()->create();
    }
}
