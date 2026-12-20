<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Staff roles (config/permissions.php):
 *   users.role         admin | manager | receptionist | custom; null = no admin access
 *   users.permissions  JSON list of permission keys, only used by the "custom" role
 *
 * Existing administrators (is_admin = 1) become role "admin". The is_admin column is kept
 * (it stays in sync: is_admin = role is "admin").
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 32)->nullable()->after('is_admin');
            $table->json('permissions')->nullable()->after('role');
        });

        DB::table('users')
            ->where('is_admin', true)
            ->whereNull('role')
            ->update(['role' => 'admin']);
    }

    public function down(): void
    {
        // After a rollback only is_admin users (= the admins) keep admin access.
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'permissions']);
        });
    }
};
