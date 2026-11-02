<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Create permissions
        $permissions = [
            'create posts',
            'edit own posts',
            'edit all posts',
            'delete own posts',
            'delete all posts',
            'publish posts',
            'manage users',
            'manage roles',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 2. Create roles and assign permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->syncPermissions(Permission::all());

        $editorRole = Role::firstOrCreate(['name' => 'editor']);
        $editorRole->syncPermissions([
            'create posts',
            'edit own posts',
            'edit all posts',
            'delete own posts',
            'delete all posts',
            'publish posts',
        ]);

        $authorRole = Role::firstOrCreate(['name' => 'author']);
        $authorRole->syncPermissions([
            'create posts',
            'edit own posts',
            'delete own posts',
            'publish posts',
        ]);

        $subscriberRole = Role::firstOrCreate(['name' => 'subscriber']);

        // 3. Create users matching the video roles
        $users = [
            [
                'name' => 'Admin Utama',
                'email' => 'admin@admin.com',
                'password' => Hash::make('password'),
                'role' => $adminRole,
            ],
            [
                'name' => 'Editor Blog',
                'email' => 'editor@editor.com',
                'password' => Hash::make('password'),
                'role' => $editorRole,
            ],
            [
                'name' => 'Author Penulis',
                'email' => 'author@author.com',
                'password' => Hash::make('password'),
                'role' => $authorRole,
            ],
            [
                'name' => 'Subscriber Pembaca',
                'email' => 'subscriber@subscriber.com',
                'password' => Hash::make('password'),
                'role' => $subscriberRole,
            ],
            // Akun tambahan
            [
                'name' => 'Shadrack JM',
                'email' => 'shadrack@blog.test',
                'password' => Hash::make('password'),
                'role' => $authorRole,
            ],
            [
                'name' => 'Jane Doe',
                'email' => 'jane@example.com',
                'password' => Hash::make('password'),
                'role' => $authorRole,
            ],
            [
                'name' => 'John Reader',
                'email' => 'john@example.com',
                'password' => Hash::make('password'),
                'role' => $subscriberRole,
            ],
        ];

        foreach ($users as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => $userData['password'],
                ]
            );

            if (! $user->hasRole($userData['role']->name)) {
                $user->assignRole($userData['role']);
            }
        }
    }
}
