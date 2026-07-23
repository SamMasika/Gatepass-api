<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gate_passes', function (Blueprint $table) {

            $table->id();

            /*
    |--------------------------------------------------------------------------
    | IDENTIFICATION
    |--------------------------------------------------------------------------
    */
            $table->string('pass_number')->unique();

            /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */
            $table->foreignId('company_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('staff_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('visit_purpose_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            /*
    |--------------------------------------------------------------------------
    | VISIT WINDOW
    |--------------------------------------------------------------------------
    */
            $table->date('valid_from');
            $table->date('valid_to');
            $table->time('time_in')->nullable();
            $table->time('time_out')->nullable();

            /*
    |--------------------------------------------------------------------------
    | FLOW TYPE
    |--------------------------------------------------------------------------
    */
            $table->enum('flow', ['ENTRY', 'EXIT'])->default('ENTRY');
            $table->enum('type', ['SINGLE', 'GROUP'])->default('SINGLE');

            /*

    |--------------------------------------------------------------------------
    | WORKFLOW STATUS (APPROVAL PROCESS)
    |--------------------------------------------------------------------------
    */
            $table->enum('workflow_status', [
                'PENDING_SUBMISSION',
                'IN_REVIEW',
                'FINAL_REVIEW',
                'PARTIALLY_APPROVED',
                'APPROVED',
                'CHECKED_IN',
                'PARTIALLY_CHECKED_IN',
                'CHECKED_OUT',
                'PARTIALLY_CHECKED_OUT',
                'COMPLETED',
                'PARTIALLY_EXITED',
                'REJECTED',
            ])->default('PENDING_SUBMISSION');

            $table->string('contact_person')->nullable();
            $table->string('contact_mobile')->nullable();

            /*
    |--------------------------------------------------------------------------
    | OPERATION STATUS (REAL WORLD STATE)
    |--------------------------------------------------------------------------
    */
            $table->enum('operation_status', [
                'PENDING',
                'ACTIVE',
                'EXPIRED'
            ])->default('PENDING');

            /*
    |--------------------------------------------------------------------------
    | AUDIT
    |--------------------------------------------------------------------------
    */
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();

            /*
    |--------------------------------------------------------------------------
    | INDEXES
    |--------------------------------------------------------------------------
    */
            $table->index('workflow_status');
            $table->index('operation_status');
            $table->index('flow');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('gate_passes');
    }
};
