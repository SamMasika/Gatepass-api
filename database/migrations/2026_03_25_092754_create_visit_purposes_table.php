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
        Schema::create('visit_purposes', function (Blueprint $table) {

            $table->id();

            // Main field
            $table->string('name', 150)->unique();

            // Optional: description for clarity
            $table->text('description')->nullable();

            // Optional: status control (active/inactive)
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Optional: soft delete (recommended for enterprise apps)
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visit_purposes');
    }
};
