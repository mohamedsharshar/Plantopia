<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // إنشاء الصلاحيات
        $permissions = [
            // صلاحيات المستخدمين
            'view-users',
            'create-users', 
            'edit-users',
            'delete-users',
            
            // صلاحيات الأدوار
            'view-roles',
            'create-roles',
            'edit-roles', 
            'delete-roles',
            
            // صلاحيات عامة
            'access-admin',
            'view-dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // إنشاء الأدوار
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $userRole = Role::firstOrCreate(['name' => 'user']);
        $moderatorRole = Role::firstOrCreate(['name' => 'moderator']);

        // إعطاء جميع الصلاحيات للأدمن
        $adminRole->givePermissionTo(Permission::all());

        // إعطاء صلاحيات محدودة للمشرف
        $moderatorRole->givePermissionTo([
            'view-users',
            'edit-users',
            'view-roles',
            'access-admin',
            'view-dashboard'
        ]);

        // إعطاء صلاحيات أساسية للمستخدم العادي
        $userRole->givePermissionTo([
            'view-dashboard'
        ]);

        // إنشاء مستخدم أدمن افتراضي
        $admin = User::firstOrCreate(
            ['email' => 'admin@plantopia.com'],
            [
                'name' => 'مدير النظام',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $admin->assignRole('admin');

        // إنشاء مستخدم مشرف
        $moderator = User::firstOrCreate(
            ['email' => 'moderator@plantopia.com'],
            [
                'name' => 'مشرف النظام',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $moderator->assignRole('moderator');

        // إنشاء مستخدم عادي
        $user = User::firstOrCreate(
            ['email' => 'user@plantopia.com'],
            [
                'name' => 'مستخدم عادي',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $user->assignRole('user');
    }
}