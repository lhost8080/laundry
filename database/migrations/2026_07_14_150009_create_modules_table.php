<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Modular feature control. Every major feature/section is a row here that
 * the Super Admin can enable/disable without touching source code. The
 * front-end and admin menus check module_enabled('key') before rendering.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();       // shop, blog, booking, wallet, riders...
            $table->string('name');
            $table->string('group')->default('features'); // sections, features, integrations
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->boolean('is_enabled')->default(true);
            $table->boolean('is_core')->default(false); // core modules cannot be disabled
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
