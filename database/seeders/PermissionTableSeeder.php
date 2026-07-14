<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionTableSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->getPermissions() as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'api',
            ]);
        }
    }

    /**
     * List of all Gate Pass system permissions
     */
    private function getPermissions(): array
    {
        return [

            /** ==============================
             * GATEPASS MANAGEMENT
             * ============================== */
            'GATEPASS_ACCESS',      // View list of gate passes
            'GATEPASS_CREATE',      // Create new gate pass
            'GATEPASS_UPDATE',      // Update gate pass details
            'GATEPASS_VIEW',        // View a single gate pass
            'GATEPASS_DELETE',      // Delete a gate pass
            'GATEPASS_APPROVE',     // Approve a gate pass

            /** ==============================
             * VISITOR MANAGEMENT
             * ============================== */
            'VISITOR_ACCESS',       // View visitors
            'VISITOR_CREATE',       // Add a visitor
            'VISITOR_UPDATE',       // Update visitor info
            'VISITOR_VIEW',         // View single visitor
            'VISITOR_DELETE',       // Delete visitor
            'VISITOR_CHECKIN',      // Mark visitor as checked in
            'VISITOR_CHECKOUT',     // Mark visitor as checked out
            'VISITOR_UPLOAD',       // Upload multiple visitors via Excel

            /** ==============================
             * COMPANY MANAGEMENT
             * ============================== */
            'COMPANY_ACCESS',   // View/list companies
            'COMPANY_CREATE',   // Add a new company
            'COMPANY_UPDATE',   // Update company details
            'COMPANY_DELETE',   // Delete a company

            /** ==============================
             * STAFF MANAGEMENT
             * ============================== */

            'STAFF_ACCESS',
            'STAFF_CREATE',
            'STAFF_UPDATE',
            'STAFF_DELETE',

            /** ==============================
             * SECTION MANAGEMENT
             * ============================== */
            'SECTION_ACCESS',
            'SECTION_CREATE',
            'SECTION_UPDATE',
            'SECTION_DELETE',

                /** ==============================
                * VISIT PURPOSE MANAGEMENT
                * ============================== */
            'VISIT_PURPOSE_ACCESS',
            'VISIT_PURPOSE_CREATE',
            'VISIT_PURPOSE_UPDATE',
            'VISIT_PURPOSE_DELETE',
                /** ==============================
                * ACCESS AREA MANAGEMENT
                * ============================== */
            'AREA_ACCESS',
            'AREA_CREATE',
            'AREA_UPDATE',
            'AREA_DELETE',

            /** ==============================
             * USER MANAGEMENT
             * ============================== */

            'USER_ACCESS',      // View/list users
            'USER_CREATE',      // Create new user
            'USER_UPDATE',      // Update user details
            'USER_DELETE',      // Delete user

            /** ==============================
             * ROLE & PERMISSION MANAGEMENT
             * ============================== */

            'ROLE_ACCESS',      // View/list roles
            'ROLE_CREATE',      // Create new role
            'ROLE_UPDATE',      // Update role details
            'ROLE_DELETE',      // Delete role
            'PERMISSION_ACCESS', // View/list permissions
            'PERMISSION_CREATE', // Create new permission
            'PERMISSION_UPDATE', // Update permission details
            'PERMISSION_DELETE', // Delete permission
            'ROLE_ASSIGN_PERMISSIONS', // Assign permissions to roles


            /** ==============================
             * DASHBOARD & REPORTS
             * ============================== */
            'DASHBOARD_ACCESS',     // Access dashboard
            'REPORTS_ACCESS',       // Access reports
            'SECURITY_DASHBOARD',
            'STAFF_DASHBOARD',


        ];
    }
}
