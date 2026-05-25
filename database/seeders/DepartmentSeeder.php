<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['name' => 'Procurement', 'slug' => 'procurement', 'color' => '#3b82f6', 'icon' => 'shopping-cart', 'sort_order' => 1],
            ['name' => 'Finance', 'slug' => 'finance', 'color' => '#10b981', 'icon' => 'chart-line', 'sort_order' => 2],
            ['name' => 'HR', 'slug' => 'hr', 'color' => '#f59e0b', 'icon' => 'users', 'sort_order' => 3],
            ['name' => 'Security', 'slug' => 'security', 'color' => '#ef4444', 'icon' => 'shield-alt', 'sort_order' => 4],
            ['name' => 'Compliance', 'slug' => 'compliance', 'color' => '#8b5cf6', 'icon' => 'balance-scale', 'sort_order' => 5],
            ['name' => 'Meal', 'slug' => 'meal', 'color' => '#f97316', 'icon' => 'utensils', 'sort_order' => 6],
            ['name' => 'Communication', 'slug' => 'communication', 'color' => '#06b6d4', 'icon' => 'bullhorn', 'sort_order' => 7],
            ['name' => 'Programs', 'slug' => 'programs', 'color' => '#ec4899', 'icon' => 'folder-open', 'sort_order' => 8],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }
    }
}
