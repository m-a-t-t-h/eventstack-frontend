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
        Schema::create('jobs_in_flights', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->bigInteger("user_id");
            $table->string("guid");
            $table->string("summary");
            $table->dateTime("completed_at")->nullable();
            $table->text("completion_message")->nullable();
            $table->smallInteger("completion_status")->nullable();

            $table->foreign("user_id")->references("id")->on("users");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs_in_flights');
    }
};
