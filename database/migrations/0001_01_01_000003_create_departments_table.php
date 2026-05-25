<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->string('color')->default('#6366f1');
            $table->string('icon')->nullable();
            $table->string('google_group_email')->nullable();
            $table->string('google_drive_folder_id')->nullable();
            $table->string('google_drive_folder_url')->nullable();
            $table->unsignedBigInteger('parent_department_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('parent_department_id')->references('id')->on('departments')->onDelete('set null');
            $table->index('slug');
            $table->index('google_drive_folder_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
