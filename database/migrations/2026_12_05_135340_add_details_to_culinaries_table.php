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
        Schema::table('culinary', function (Blueprint $table) {
            $table->string('opening_hours')->nullable()->after('region');
            $table->string('price_range')->nullable()->after('opening_hours');
            $table->string('facilities')->nullable()->after('price_range');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('culinary', function (Blueprint $table) {
            $table->dropColumn(['opening_hours', 'price_range', 'facilities']);
        });
    }
};
