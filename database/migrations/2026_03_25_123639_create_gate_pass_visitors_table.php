<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gate_pass_visitors', function (Blueprint $table) {

            $table->id();

            /*
    |--------------------------------------------------------------------------
    | RELATION
    |--------------------------------------------------------------------------
    */
            $table->foreignId('gate_pass_id')
                ->constrained('gate_passes')
                ->cascadeOnDelete();

            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');

            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('id_number')->nullable();

            $table->timestamps();

            /*
    |--------------------------------------------------------------------------
    | INDEXES
    |--------------------------------------------------------------------------
    */
            $table->index('gate_pass_id');
            $table->index('phone');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gate_pass_visitors');
    }
};
