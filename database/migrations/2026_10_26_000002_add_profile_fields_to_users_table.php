<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('area_id')->nullable()->index();
            $table->string('phone')->nullable();
            $table->string('blood_group', 3)->nullable();
            $table->text('bio')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['area_id']);
            $table->dropColumn(['area_id', 'phone', 'blood_group', 'bio', 'latitude', 'longitude']);
        });
    }
};
