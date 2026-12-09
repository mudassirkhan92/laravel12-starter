<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class LaratrustSeeder extends Seeder
{
    public function run(): void
    {
        // ---- 1. Permissions: module-action ----
        $modules = ['products', 'orders', 'users'];
        $actions = ['view', 'create', 'update', 'delete'];
        $all = [];

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                $name = "$module-$action";
                Permission::firstOrCreate(['name' => $name], [
                    'display_name' => ucfirst($action).' '.ucfirst($module),
                    'description'  => ucfirst($action).' '.ucfirst($module),
                ]);
                $all[] = $name;
            }
        }

        // ---- 2. Roles ----
        $structure = [
            // superadmin ko permissions ki zaroorat nahi (Gate::before + role:superadmin)
            'superadmin' => [],
            'admin'      => $all,
            'employee'   => [
                'products-view', 'products-create', 'products-update',
                'orders-view', 'orders-create', 'orders-update',
            ],
            'customer'   => ['products-view', 'orders-view', 'orders-create'],
        ];

        foreach ($structure as $name => $perms) {
            $role = Role::firstOrCreate(['name' => $name], [
                'display_name' => ucwords($name),
                'description'  => ucwords($name),
            ]);
            $role->syncPermissions($perms);
        }

        // ---- 3. SuperAdmin (global role, koi business nahi) ----
        $super = $this->makeUser('Super Admin', 'superadmin@app.com', null);
        if (! $super->hasRole('superadmin')) {
            $super->addRole('superadmin');
        }

        // ---- 4. Do demo businesses (isolation test ke liye) ----
        foreach ([
            'demo' => 'Demo Business',
            'acme' => 'Acme Traders',
        ] as $slug => $title) {
            $business = Business::firstOrCreate(['name' => $slug], ['display_name' => $title]);

            $this->assign($this->makeUser("$title Admin",    "admin@$slug.test",    $business), 'admin',    $business);
            $this->assign($this->makeUser("$title Employee", "employee@$slug.test", $business), 'employee', $business);
            $this->assign($this->makeUser("$title Customer", "customer@$slug.test", $business), 'customer', $business);
        }
    }

    private function makeUser(string $name, string $email, ?Business $business): User
    {
        $user = User::firstOrNew(['email' => $email]);

        if (! $user->exists) {
            $user->name = $name;
            $user->password = 'password';          // 'hashed' cast hash kar dega (sirf dev ke liye)
            $user->email_verified_at = now();
            $user->business_id = $business?->id;
            $user->save();
        }

        return $user;
    }

    private function assign(User $user, string $role, Business $business): void
    {
        if (! $user->hasRole($role, $business)) {
            $user->addRole($role, $business);
        }
    }
}