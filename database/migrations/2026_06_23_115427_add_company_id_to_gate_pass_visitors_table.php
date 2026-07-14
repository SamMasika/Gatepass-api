<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('gate_pass_visitors', function (Blueprint $table) {

            $table->unsignedBigInteger('company_id')
                ->nullable()
                ->after('id_number');

            // Optional: foreign key constraint
            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('gate_pass_visitors', function (Blueprint $table) {

            $table->dropForeign(['company_id']);
            $table->dropColumn('company_id');
        });
    }
};
