<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Student permissions
            'view-student',
            'create-student',
            'update-student',
            'delete-student',
            'import-student',
            'export-student',

            // Teacher permissions
            'view-teacher',
            'create-teacher',
            'update-teacher',
            'delete-teacher',

            // Class permissions
            'view-class',
            'create-class',
            'update-class',
            'delete-class',

            // Subject permissions
            'view-subject',
            'create-subject',
            'update-subject',
            'delete-subject',

            // Attendance permissions
            'view-attendance',
            'mark-attendance',
            'edit-attendance',

            // Exam permissions
            'view-exam',
            'create-exam',
            'update-exam',
            'delete-exam',

            // Grade permissions
            'view-grade',
            'enter-grade',
            'update-grade',
            'delete-grade',

            // Fee permissions
            'view-fee',
            'create-fee',
            'update-fee',
            'delete-fee',
            'collect-payment',

            // Payroll permissions
            'view-payroll',
            'generate-payroll',
            'process-payroll',

            // Timetable permissions
            'view-timetable',
            'create-timetable',
            'update-timetable',
            'delete-timetable',

            // Notification permissions
            'view-notification',
            'create-notification',
            'send-notification',

            // Report permissions
            'view-reports',
            'generate-reports',
            'export-reports',

            // School management (super admin)
            'manage-schools',
            'view-analytics',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions

        // Super Admin - Full access
        $superAdmin = Role::create(['name' => 'super-admin']);
        $superAdmin->givePermissionTo(Permission::all());

        // School Admin - All school operations
        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo([
            'view-student', 'create-student', 'update-student', 'delete-student', 'import-student', 'export-student',
            'view-teacher', 'create-teacher', 'update-teacher', 'delete-teacher',
            'view-class', 'create-class', 'update-class', 'delete-class',
            'view-subject', 'create-subject', 'update-subject', 'delete-subject',
            'view-attendance', 'mark-attendance', 'edit-attendance',
            'view-exam', 'create-exam', 'update-exam', 'delete-exam',
            'view-grade', 'enter-grade', 'update-grade', 'delete-grade',
            'view-fee', 'create-fee', 'update-fee', 'delete-fee', 'collect-payment',
            'view-payroll', 'generate-payroll', 'process-payroll',
            'view-timetable', 'create-timetable', 'update-timetable', 'delete-timetable',
            'view-notification', 'create-notification', 'send-notification',
            'view-reports', 'generate-reports', 'export-reports',
        ]);

        // Teacher - Limited access
        $teacher = Role::create(['name' => 'teacher']);
        $teacher->givePermissionTo([
            'view-student',
            'view-class',
            'view-subject',
            'view-attendance', 'mark-attendance',
            'view-exam',
            'view-grade', 'enter-grade',
            'view-timetable',
            'view-notification',
            'view-payroll', // own payroll only
        ]);

        // Student - View only
        $student = Role::create(['name' => 'student']);
        $student->givePermissionTo([
            'view-attendance', // own attendance
            'view-grade', // own grades
            'view-timetable', // own timetable
            'view-fee', // own fees
            'view-notification',
        ]);

        // Parent - View student data
        $parent = Role::create(['name' => 'parent']);
        $parent->givePermissionTo([
            'view-attendance',
            'view-grade',
            'view-timetable',
            'view-fee',
            'view-notification',
        ]);

        $this->command->info('Roles and permissions created successfully!');
    }
}
