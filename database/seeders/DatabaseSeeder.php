<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(ShopSeeder::class);
        $this->call(AttributePresetValueSeeder::class);
        $this->call(ProductVariantSeeder::class);
        $this->seedRolesAndPermissions();

        User::query()->updateOrCreate(
            ['email' => 'customer@serag.test'],
            [
                'name' => 'Demo Customer',
                'password' => Hash::make('password'),
                'role' => 'user',
                'is_active' => true,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'admin@serag.test'],
            [
                'name' => 'Demo Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'superadmin@serag.test'],
            [
                'name' => 'Demo Super Admin',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );

        StoreSetting::setValue('store_name', 'Serag Shop');
        StoreSetting::setValue('store_email', 'support@serag.test');
        StoreSetting::setValue('store_phone', '+218 91 000 0000');
        StoreSetting::setValue('store_address', 'Tripoli, Libya');
        StoreSetting::setValue('footer_tagline', 'Curated essentials for modern living. Quality products, secure checkout, and care at every step.');
    }

    private function seedRolesAndPermissions(): void
    {
        $permissionMap = config('permissions.permissions', []);

        foreach ($permissionMap as $slug => $name) {
            Permission::query()->updateOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );
        }

        foreach (config('permissions.roles', []) as $slug => $roleConfig) {
            $role = Role::query()->updateOrCreate(
                ['slug' => $slug],
                ['name' => $roleConfig['label']]
            );

            $permissionIds = Permission::query()
                ->whereIn('slug', $roleConfig['permissions'] ?? [])
                ->pluck('id');

            $role->permissions()->sync($permissionIds);
        }
    }
}
