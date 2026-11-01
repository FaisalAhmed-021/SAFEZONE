<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedBigInteger('from_area_id')->index();
            $table->unsignedBigInteger('to_area_id')->index();
            $table->dateTime('departs_at')->index();
            $table->unsignedTinyInteger('seats')->default(1);
            $table->string('car_serial');
            $table->string('car_details')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('ride_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ride_id')->constrained('rides')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('message', 300)->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
            $table->unique(['ride_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ride_requests');
        Schema::dropIfExists('rides');
    }
};
