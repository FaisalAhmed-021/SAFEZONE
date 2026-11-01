<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emergency_contacts', function (Blueprint $table) {
            $table->id();
            // null area_id = applies to every area (e.g. a national helpline)
            $table->unsignedBigInteger('area_id')->nullable()->index();
            $table->string('service');
            $table->string('name');
            $table->string('phone', 30);
            $table->string('address')->nullable();
            $table->string('notes', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emergency_contacts');
    }
};
