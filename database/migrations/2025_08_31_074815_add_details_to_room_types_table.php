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
        Schema::table('room_types', function (Blueprint $table) {
            // Menambahkan kolom-kolom baru setelah kolom 'price'
            $table->integer('capacity')->after('price')->default(2);
            $table->tinyInteger('rating')->after('capacity')->nullable();
            $table->boolean('is_popular')->after('rating')->default(false);
            
            // KOLOM BARU UNTUK SARAPAN
            $table->boolean('includes_breakfast')->after('is_popular')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('room_types', function (Blueprint $table) {
            // Untuk membatalkan (rollback) migration
            $table->dropColumn(['capacity', 'rating', 'is_popular', 'includes_breakfast']);
        });
    }
};