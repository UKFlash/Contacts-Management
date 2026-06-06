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
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('status')->default('active');
            $table->unsignedBigInteger('merged_into_id')->nullable();
            $table->foreign('merged_into_id')->references('id')->on('contacts')->onDelete('set null');
            $table->json('additional_data')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropForeign(['merged_into_id']);
            $table->dropColumn(['status', 'merged_into_id', 'additional_data']);
        });
    }
};
