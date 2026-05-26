<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change the attendance enum from 'attending'/'not_attending' to 'yes'/'no'
        DB::statement("ALTER TABLE `r_s_v_p_s` CHANGE `attendance` `attendance` ENUM('yes', 'no') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE `r_s_v_p_s` CHANGE `attendance` `attendance` ENUM('attending', 'not_attending') NOT NULL");
    }
};
