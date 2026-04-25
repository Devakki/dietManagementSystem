<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if password column doesn't exist before adding it
        if (!Schema::hasColumn('patients', 'password')) {
            Schema::table('patients', function (Blueprint $table) {
                $table->string('password')->nullable()->after('mobile_number');
            });
        }

        // Check if remember_token column doesn't exist before adding it
        if (!Schema::hasColumn('patients', 'remember_token')) {
            Schema::table('patients', function (Blueprint $table) {
                $table->rememberToken()->after('password');
            });
        }

        // Set default password for existing patients (they should change it after first login)
        DB::table('patients')->whereNull('password')->update([
            'password' => Hash::make('password123'),
        ]);

        // Make password required
        Schema::table('patients', function (Blueprint $table) {
            $table->string('password')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn(['password', 'remember_token']);
        });
    }
};
