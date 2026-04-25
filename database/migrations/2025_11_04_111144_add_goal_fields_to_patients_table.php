<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->enum('goal_type', ['weight_loss', 'health_related'])->nullable()->after('remark');
            $table->decimal('target_weight', 5, 2)->nullable()->comment('Target weight in kg')->after('goal_type');
            $table->text('health_goal')->nullable()->comment('Health related goals')->after('target_weight');
            $table->date('goal_start_date')->nullable()->after('health_goal');
            $table->date('goal_target_date')->nullable()->after('goal_start_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn(['goal_type', 'target_weight', 'health_goal', 'goal_start_date', 'goal_target_date']);
        });
    }
};
