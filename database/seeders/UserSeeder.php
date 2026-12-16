<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    // Hanya untuk demo tes, jangan dipakai di production
    private const PASSWORD = 'password';

    public function run(): void
    {
        foreach (UserRole::cases() as $role) {
            Role::findOrCreate($role->value, 'web');

            $username = str_replace('_', '', $role->value); // super_admin -> superadmin

            $user = User::updateOrCreate(
                ['username' => $username],
                [
                    'name'     => $role->getLabel(),
                    'email'    => "{$username}@email.com",
                    'password' => self::PASSWORD, // di-hash oleh cast
                ],
            );

            $user->syncRoles($role->value);
        }
    }
}
