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
        Schema::create('gate_pass_transactions', function (Blueprint $table) {

            $table->id();

            /*
        |--------------------------------------------------------------------------
        | RELATIONS
        |--------------------------------------------------------------------------
        */
            $table->foreignId('gate_pass_id')
                ->constrained('gate_passes')
                ->cascadeOnDelete();

            $table->foreignId('visitor_id')
                ->constrained('gate_pass_visitors')
                ->cascadeOnDelete();

            /*
        |--------------------------------------------------------------------------
        | DAILY TRANSACTION
        |--------------------------------------------------------------------------
        */
            $table->date('transaction_date');

            /*
        |--------------------------------------------------------------------------
        | ENTRY APPROVAL (GATE 1)
        |--------------------------------------------------------------------------
        */
            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('approved_at')->nullable();

            /*
        |--------------------------------------------------------------------------
        | CHECK-IN FLOW
        |--------------------------------------------------------------------------
        | PENDING     = Waiting Gate 1 approval
        | APPROVED    = Approved by Gate 1
        | CHECKED_IN  = Entered through Gate 2
        | REJECTED    = Rejected at entry
        |--------------------------------------------------------------------------
        */
            $table->enum('checkin_status', [
                'PENDING',
                'APPROVED',
                'CHECKED_IN',
                'CHECKED_OUT',
                'EXITING',
                'REJECTED'
            ])->default('PENDING');

            $table->foreignId('checkin_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('checkin_at')->nullable();

            /*
        |--------------------------------------------------------------------------
        | CHECK-OUT FLOW
        |--------------------------------------------------------------------------
        | PENDING      = Still inside
        | EXITING      = Started exit process
        | CHECKED_OUT  = Fully exited
        | REJECTED     = Exit rejected
        |--------------------------------------------------------------------------
        */
            $table->enum('checkout_status', [
                'PENDING',
                'EXITING',
                'CHECKED_OUT',
                'REJECTED'
            ])->default('PENDING');

            $table->foreignId('checkout_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('checkout_at')->nullable();

            /*
        |--------------------------------------------------------------------------
        | CURRENT LOCATION
        |--------------------------------------------------------------------------
        */
            $table->enum('current_gate', [
                'GATE_1',
                'GATE_2',
                'INSIDE'
            ])->nullable();

            $table->timestamps();

            /*
        |--------------------------------------------------------------------------
        | CONSTRAINTS & INDEXES
        |--------------------------------------------------------------------------
        */
            $table->unique([
                'visitor_id',
                'transaction_date'
            ]);

            $table->index([
                'gate_pass_id',
                'transaction_date'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gate_pass_transactions');
    }
};
