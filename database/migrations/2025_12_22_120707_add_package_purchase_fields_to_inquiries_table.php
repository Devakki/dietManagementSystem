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
        Schema::table('inquiries', function (Blueprint $table) {
            // Package purchase fields
            $table->foreignId('pricing_package_id')->nullable()->after('service')->constrained('pricing_packages')->nullOnDelete();
            
            // User health details for weight loss journey
            $table->decimal('current_weight', 5, 2)->nullable()->after('pricing_package_id');
            $table->decimal('target_weight', 5, 2)->nullable()->after('current_weight');
            $table->unsignedTinyInteger('age')->nullable()->after('target_weight');
            $table->enum('gender', ['male', 'female', 'other'])->nullable()->after('age');
            $table->json('health_conditions')->nullable()->after('gender'); // Array of conditions like diabetes, PCOD, thyroid, etc.
            
            // Source tracking
            $table->string('source')->nullable()->after('health_conditions'); // 'inquiry', 'start-journey', 'contact'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropForeign(['pricing_package_id']);
            $table->dropColumn([
                'pricing_package_id',
                'current_weight',
                'target_weight',
                'age',
                'gender',
                'health_conditions',
                'source',
            ]);
        });
    }
};
