<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->string('icon', 100)->nullable();
            $table->string('route_name', 150)->nullable();
            $table->integer('sort_order')->default(0);
            $table->tinyInteger('is_active')->default(1);
            $table->timestamps();
        });

        Schema::create('user_module_permissions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->tinyInteger('can_view')->default(0);
            $table->tinyInteger('can_create')->default(0);
            $table->tinyInteger('can_update')->default(0);
            $table->tinyInteger('can_delete')->default(0);
            $table->tinyInteger('can_global')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'module_id']);
        });

        DB::table('modules')->insert([
            [
                'name' => 'Dealers',
                'slug' => 'dealers',
                'icon' => 'fas fa-store',
                'route_name' => 'employee.dealers',
                'sort_order' => 1,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Employees',
                'slug' => 'employees',
                'icon' => 'fas fa-users',
                'route_name' => 'employee.employees',
                'sort_order' => 2,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('user_module_permissions');
        Schema::dropIfExists('modules');
    }
};
