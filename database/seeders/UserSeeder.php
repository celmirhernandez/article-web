<?php

namespace Database\Seeders;

use App\Laravel\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed the demo user account.
     */
    public function run(): void
    {
        $user = User::withTrashed()->updateOrCreate(
            ['email' => env('USER_EMAIL', 'user@example.com')],
            [
                'name' => env('USER_NAME', 'User'),
                'password' => env('USER_PASSWORD', 'password'),
            ]
        );

        $user->forceFill(['deleted_at' => null])->save();
    }
}
