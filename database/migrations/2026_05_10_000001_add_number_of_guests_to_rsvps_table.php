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
        Schema::table('r_s_v_p_s', function (Blueprint $table) {
            $table->integer('number_of_guests')->default(1)->after('attendance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('r_s_v_p_s', function (Blueprint $table) {
            $table->dropColumn('number_of_guests');
        });
    }
};
