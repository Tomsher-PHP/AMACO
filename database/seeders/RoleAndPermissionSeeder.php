<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Roles
        $roles = [
            ['id' => 1, 'name' => 'Super Admin', 'guard_name' => 'web', 'is_active' => 1],
            ['id' => 2, 'name' => 'Admin', 'guard_name' => 'web', 'is_active' => 1],
            ['id' => 9, 'name' => 'Manager', 'guard_name' => 'web', 'is_active' => 1],
            ['id' => 10, 'name' => 'Content Writer', 'guard_name' => 'web', 'is_active' => 1],
            ['id' => 14, 'name' => 'Testing Role', 'guard_name' => 'web', 'is_active' => 1],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(['id' => $role['id']], $role);
        }

        // 2. Permissions
        $permissions = [
            ['id' => 3, 'parent_id' => null, 'name' => 'manage_roles', 'title' => 'Manage Roles', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 1],
            ['id' => 4, 'parent_id' => null, 'name' => 'manage_products', 'title' => 'Manage Products', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 7],
            ['id' => 5, 'parent_id' => null, 'name' => 'manage_categories', 'title' => 'Manage Categories', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 3],
            ['id' => 6, 'parent_id' => null, 'name' => 'manage_brands', 'title' => 'Manage Brands', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 4],
            ['id' => 9, 'parent_id' => null, 'name' => 'product_reviews', 'title' => 'Manage Product Reviews', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 8],
            ['id' => 10, 'parent_id' => null, 'name' => 'manage_orders', 'title' => 'Manage Orders', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 11, 'parent_id' => null, 'name' => 'manage_customers', 'title' => 'Manage Customers', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 12, 'parent_id' => null, 'name' => 'upload_files', 'title' => 'Manage Uploaded Files', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 13, 'parent_id' => null, 'name' => 'view_reports', 'title' => 'View Reports', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 14, 'parent_id' => null, 'name' => 'manage_marketing', 'title' => 'Manage Marketing', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 15, 'parent_id' => null, 'name' => 'website_setup', 'title' => 'Manage Website Setup', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 17, 'parent_id' => null, 'name' => 'manage_staffs', 'title' => 'Manage Staffs', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 2],
            ['id' => 18, 'parent_id' => null, 'name' => 'settings', 'title' => 'Manage General Settings', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 23, 'parent_id' => null, 'name' => 'manage_faq', 'title' => 'Manage FAQ ', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 24, 'parent_id' => null, 'name' => 'manage_blogs', 'title' => 'Manage Blogs', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 25, 'parent_id' => null, 'name' => 'newsletter_subscribers', 'title' => 'Newsletter Subscribers', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 26, 'parent_id' => 3, 'name' => 'view_role', 'title' => 'View Roles', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 27, 'parent_id' => 3, 'name' => 'add_role', 'title' => 'Add Roles', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 28, 'parent_id' => 3, 'name' => 'edit_role', 'title' => 'Edit Roles', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 29, 'parent_id' => 17, 'name' => 'view_staff', 'title' => 'View Staff', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 30, 'parent_id' => 17, 'name' => 'add_staff', 'title' => 'Add Staff', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 31, 'parent_id' => 17, 'name' => 'edit_staff', 'title' => 'Edit Staff', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 32, 'parent_id' => 4, 'name' => 'view_product', 'title' => 'View Products', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 33, 'parent_id' => 4, 'name' => 'add_product', 'title' => 'Add Product', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 34, 'parent_id' => 4, 'name' => 'edit_product', 'title' => 'Edit Products', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 35, 'parent_id' => 5, 'name' => 'view_category', 'title' => 'View Categories', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 36, 'parent_id' => 5, 'name' => 'add_category', 'title' => 'Add Category', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 37, 'parent_id' => 5, 'name' => 'edit_category', 'title' => 'Edit Category', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 38, 'parent_id' => 6, 'name' => 'view_brand', 'title' => 'View Brands', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 39, 'parent_id' => 6, 'name' => 'add_brand', 'title' => 'Add Brand', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 40, 'parent_id' => 6, 'name' => 'edit_brand', 'title' => 'Edit Brand', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 41, 'parent_id' => 24, 'name' => 'view_blog', 'title' => 'View Blogs', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 42, 'parent_id' => 24, 'name' => 'add_blog', 'title' => 'Add Blog', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 43, 'parent_id' => 24, 'name' => 'edit_blog', 'title' => 'Edit Blog', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 44, 'parent_id' => 4, 'name' => 'import_product', 'title' => 'Import Products', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 45, 'parent_id' => null, 'name' => 'manage_specifications', 'title' => 'Manage Specifications', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 46, 'parent_id' => 45, 'name' => 'view_specification', 'title' => 'View Specification', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 47, 'parent_id' => 45, 'name' => 'add_specification', 'title' => 'Add Specification', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 48, 'parent_id' => 45, 'name' => 'edit_specification', 'title' => 'Edit Specification', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 49, 'parent_id' => 45, 'name' => 'delete_specification', 'title' => 'Delete Specification', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 50, 'parent_id' => null, 'name' => 'manage_attributes', 'title' => 'Manage Attributes', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 51, 'parent_id' => 50, 'name' => 'view_attribute', 'title' => 'View Attribute', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 52, 'parent_id' => 50, 'name' => 'add_attribute', 'title' => 'Add Attribute', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 53, 'parent_id' => 50, 'name' => 'edit_attribute', 'title' => 'Edit Attribute', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 54, 'parent_id' => 50, 'name' => 'delete_attribute', 'title' => 'Delete Attribute', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 55, 'parent_id' => null, 'name' => 'manage_testimonials', 'title' => 'Manage Testimonials', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 56, 'parent_id' => 55, 'name' => 'view_testimonials', 'title' => 'View Testimonials', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 57, 'parent_id' => 55, 'name' => 'add_testimonials', 'title' => 'Add Testimonials', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 58, 'parent_id' => 55, 'name' => 'edit_testimonials', 'title' => 'Edit Testimonials', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 89, 'parent_id' => null, 'name' => 'manage_pc_builder', 'title' => 'Manage PC Builder', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 0],
            ['id' => 90, 'parent_id' => null, 'name' => 'manage_services', 'title' => 'Manage Services', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 1],
            ['id' => 91, 'parent_id' => null, 'name' => 'manage_job_vacancies', 'title' => 'Manage Job Vacancies', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 92, 'parent_id' => null, 'name' => 'manage_job_applications', 'title' => 'Manage Job Applications', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
            ['id' => 93, 'parent_id' => null, 'name' => 'manage_subsidiaries', 'title' => 'Manage Subsidiaries', 'guard_name' => 'web', 'is_active' => 1, 'sort_order' => 50],
        ];

        foreach ($permissions as $permission) {
            DB::table('permissions')->updateOrInsert(['id' => $permission['id']], $permission);
        }

        // 3. Role Has Permissions
        $rolePermissions = [
            // Super Admin (Role 1)
            [3, 1], [4, 1], [5, 1], [6, 1], [9, 1], [10, 1], [11, 1], [12, 1], [13, 1], [14, 1],
            [15, 1], [17, 1], [18, 1], [23, 1], [24, 1], [25, 1], [26, 1], [27, 1], [28, 1], [29, 1],
            [30, 1], [31, 1], [32, 1], [33, 1], [34, 1], [35, 1], [36, 1], [37, 1], [38, 1], [39, 1],
            [40, 1], [41, 1], [42, 1], [43, 1], [44, 1], [45, 1], [46, 1], [47, 1], [48, 1], [49, 1],
            [50, 1], [51, 1], [52, 1], [53, 1], [54, 1], [55, 1], [56, 1], [57, 1], [58, 1], [89, 1],
            [90, 1], [91, 1], [92, 1], [93, 1],
            // Admin (Role 2)
            [4, 2], [5, 2], [6, 2], [9, 2], [10, 2], [11, 2], [12, 2], [13, 2], [17, 2], [32, 2],
            [33, 2], [34, 2], [35, 2], [36, 2], [37, 2], [38, 2], [39, 2], [40, 2], [44, 2], [89, 2],
            // Manager (Role 9)
            [3, 9], [11, 9], [12, 9],
            // Content Writer (Role 10)
            [12, 10], [17, 10],
            // Testing Role (Role 14)
            [3, 14], [10, 14], [11, 14], [18, 14],
        ];

        foreach ($rolePermissions as [$permId, $roleId]) {
            DB::table('role_has_permissions')->updateOrInsert([
                'permission_id' => $permId,
                'role_id' => $roleId,
            ]);
        }

        // 4. Default Admin User
        $user = User::firstOrCreate(
            ['email' => 'admin@amaco.com'],
            [
                'id' => 1,
                'name' => 'admin',
                'user_type' => 'admin',
                'password' => Hash::make('12345678'),
                'email_verified_at' => now(),
            ]
        );

        // 5. Model Has Roles
        DB::table('model_has_roles')->updateOrInsert([
            'role_id' => 1,
            'model_type' => 'App\\Models\\User',
            'model_id' => $user->id,
        ]);

        // 6. Default Languages
        DB::table('languages')->updateOrInsert(
            ['id' => 1],
            [
                'name' => 'English',
                'code' => 'en',
                'app_lang_code' => 'en',
                'rtl' => 0,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('languages')->updateOrInsert(
            ['id' => 2],
            [
                'name' => 'Arabic',
                'code' => 'ar',
                'app_lang_code' => 'ar',
                'rtl' => 1,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // 7. Role Translations
        DB::table('role_translations')->updateOrInsert(
            ['id' => 1],
            [
                'role_id' => 3,
                'name' => 'Shop Manger',
                'lang' => 'en',
                'created_at' => '2023-05-01 18:16:07',
                'updated_at' => '2023-05-01 18:16:07',
            ]
        );

        // 8. Staff
        DB::table('staff')->updateOrInsert(
            ['id' => 1],
            [
                'user_id' => 107,
                'role_id' => 2,
                'created_at' => '2026-07-07 00:49:54',
                'updated_at' => '2026-07-07 00:49:54',
            ]
        );

        // 9. Initial Uploads
        DB::table('uploads')->updateOrInsert(
            ['id' => 1],
            [
                'file_original_name' => 'Gemini_Generated_Image_nmkahnmkahnmkahn',
                'file_name' => 'uploads/all/6uFNiNnxm2PmAX7ydjcurv4nxByn2jIxGYQc34cn.jpg',
                'user_id' => 1,
                'file_size' => 846003,
                'extension' => 'jpeg',
                'type' => 'image',
                'external_link' => null,
                'created_at' => '2026-10-09 09:46:30',
                'updated_at' => '2026-10-09 09:46:30',
            ]
        );
    }
}
