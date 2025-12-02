<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
public function run(): void
{
    // Buat role & permission awal
    $manageAll = Permission::firstOrCreate(['name'=> 'manage-all']);
    $entryData = Permission::firstOrCreate(['name'=> 'entry-data']);
    $viewData = Permission::firstOrCreate(['name'=> 'view-data']);

    $adminRole = Role::firstOrCreate(['name' => 'admin']);
    $siswaRole = Role::firstOrCreate(['name' => 'siswa']);
    $guruRole = Role::firstOrCreate(['name' => 'guru']);

    $adminRole->givePermissionTo([$manageAll, $entryData, $viewData]);
    $siswaRole->givePermissionTo([$entryData]);
    $guruRole->givePermissionTo([$viewData]);

    // Buat user admin awal
    $admin = User::factory()->create([
        'name' => 'Admin',
        'email' => 'admin@gmail.com',
        'password' => bcrypt('password'),
    ]);
    $admin->assignRole('admin');
}

}
