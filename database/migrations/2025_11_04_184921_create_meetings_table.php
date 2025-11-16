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
        Schema::create('meetings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('payment_id')->nullable()->constrained()->onDelete('set null');
            $table->integer('meeting_number')->comment('Meeting sequence number (1-4)');
            $table->dateTime('meeting_date');
            $table->decimal('weight', 5, 2)->nullable()->comment('Weight recorded in kg');
            $table->decimal('height', 5, 2)->nullable()->comment('Height recorded in cm');
            $table->text('difficulties')->nullable()->comment('Difficulties discussed during meeting');
            $table->text('changes_needed')->nullable()->comment('Changes discussed or requested');
            $table->text('weakness_notes')->nullable()->comment('Any weakness or health concerns noted');
            $table->text('general_notes')->nullable()->comment('General meeting notes');
            $table->enum('status', ['scheduled', 'completed', 'cancelled', 'missed'])->default('scheduled');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meetings');
    }
};
