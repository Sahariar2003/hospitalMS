<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\Setting;

class ProductionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Create roles
        $roles = [
            ['name' => 'super_admin'],
            ['name' => 'admin'],
            ['name' => 'doctor'],
            ['name' => 'nurse'],
            ['name' => 'receptionist'],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }

        // Create super admin user
        $superAdminRole = Role::where('name', 'super_admin')->first();
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@hospital.com',
            'password' => Hash::make('admin123'),
            'role_id' => $superAdminRole->id,
        ]);

        // Create default settings
        $settings = [
            ['key' => 'hospital_name', 'value' => 'General Hospital'],
            ['key' => 'hospital_address', 'value' => '123 Main St, City, State'],
            ['key' => 'hospital_phone', 'value' => '+1-234-567-8900'],
            ['key' => 'hospital_email', 'value' => 'info@hospital.com'],
            ['key' => 'appointment_fee', 'value' => '50.00'],
            ['key' => 'currency', 'value' => 'USD'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $this->command->info('Production data seeded successfully!');
        $this->command->info('Super Admin Login: admin@hospital.com / admin123');
    }
}
