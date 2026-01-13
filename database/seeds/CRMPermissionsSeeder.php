<?php

namespace Database\Seeds;  // Changez de Seeders à Seeds

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CRMPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Créer les permissions CRM
        $permissions = [
            'crm_dashboard',
            'crm_clients',
            'crm_invoicing',
            'crm_recovery',
            'crm_performance',
            'crm_analytics',
            'crm_admin',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Assigner toutes les permissions CRM aux Super Admin et Admin
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        
        $superAdminRole->givePermissionTo($permissions);
        $adminRole->givePermissionTo($permissions);

        // Permissions limitées pour les autres rôles
        $managerRole = Role::firstOrCreate(['name' => 'Manager']);
        $managerRole->givePermissionTo(['crm_dashboard', 'crm_clients', 'crm_invoicing', 'crm_recovery', 'crm_performance']);

        $commercialRole = Role::firstOrCreate(['name' => 'Commercial']);
        $commercialRole->givePermissionTo(['crm_dashboard', 'crm_clients', 'crm_invoicing']);

        $comptoirRole = Role::firstOrCreate(['name' => 'Agent Comptoir']);
        $comptoirRole->givePermissionTo(['crm_dashboard', 'crm_clients', 'crm_invoicing', 'crm_recovery']);

        echo "✅ Permissions CRM créées avec succès\n";
    }
}