<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Creates the public demo accounts. They use a well-known password, so
     * they are only created while the demo driver is active.
     */
    public function run(): void
    {
        if (config('whatsapp.driver') !== 'demo') {
            $this->command?->warn('Demo accounts skipped: WPP_DRIVER is not "demo".');

            return;
        }

        foreach (['admin' => true, 'operator' => false] as $name => $isAdmin) {
            $user = User::firstOrNew(['email' => "{$name}@example.com"]);
            $user->fill(['name' => 'Demo '.ucfirst($name), 'password' => 'password']);
            $user->is_admin = $isAdmin;
            $user->save();
        }
    }
}
