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
        Schema::table('shops', function (Blueprint $table) {
            $table->unsignedInteger('ppn')->default(11);
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->unsignedInteger('ppn_rate')->default(11);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->dropColumn('ppn');
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('ppn_rate');
        });
    }
};
