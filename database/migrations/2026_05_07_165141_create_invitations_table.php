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
    Schema::create('invitations', function (Blueprint $table) {

        $table->id();

        $table->foreignId('user_id')
              ->constrained()
              ->onDelete('cascade');

        $table->string('slug')->unique();

        $table->string('title');

        $table->string('groom_name');
        $table->string('bride_name');

        $table->date('event_date');

        $table->string('venue');

        $table->text('story')->nullable();

        $table->string('music')->nullable();

        $table->string('cover_image')->nullable();

        $table->string('theme')->default('classic');

        $table->string('primary_color')
              ->default('#d63384');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invitations');
    }
};
