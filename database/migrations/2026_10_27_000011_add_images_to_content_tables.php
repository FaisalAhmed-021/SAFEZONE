<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('image_path')->nullable();
        });

        Schema::table('group_posts', function (Blueprint $table) {
            $table->string('image_path')->nullable();
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->string('image_path')->nullable();
        });

        Schema::table('listings', function (Blueprint $table) {
            $table->string('image_path')->nullable();
        });

        Schema::table('rides', function (Blueprint $table) {
            $table->string('car_photo')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('image_path');
        });

        Schema::table('group_posts', function (Blueprint $table) {
            $table->dropColumn('image_path');
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn('image_path');
        });

        Schema::table('listings', function (Blueprint $table) {
            $table->dropColumn('image_path');
        });

        Schema::table('rides', function (Blueprint $table) {
            $table->dropColumn('car_photo');
        });
    }
};
