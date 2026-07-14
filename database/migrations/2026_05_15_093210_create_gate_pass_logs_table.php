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
        Schema::create('gate_pass_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('gate_pass_id')->constrained()->cascadeOnDelete();

            $table->string('action');
            // e.g. CREATED, SUBMITTED, GATE2_APPROVED, CHECKED_IN

            $table->string('from_status')->nullable();
            $table->string('to_status')->nullable();

            $table->string('gate')->nullable();
            // GATE1 / GATE2 / SYSTEM

            $table->foreignId('performed_by')->nullable()->constrained('users');

            $table->text('note')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gate_pass_logs');
    }
};
