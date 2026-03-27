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
        Schema::create('daily_attandances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignUuid('weekly_attandance_id')->constrained()->onDelete('cascade');
            $table->date('date');
            $table->time('on_duty')->nullable();
            $table->time('off_duty')->nullable();
            $table->integer("revived")->default(0);
            $table->integer("treatment")->default(0);
            // Major Surgery
            $table->integer("surgMaj")->default(0);
            // Minor Surgery
            $table->integer("surgMin")->default(0);
            $table->integer("autopsy")->default(0);
            $table->integer("burial")->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_attandances');
    }
};
