<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->string('mood')->nullable();
            $table->unsignedSmallInteger('max_minutes')->nullable();
            $table->unsignedInteger('pick')->nullable();
            $table->unsignedInteger('pick_round')->default(0);
        });

        Schema::table('members', function (Blueprint $table) {
            $table->unsignedTinyInteger('color')->default(0);
        });

        Schema::table('votes', function (Blueprint $table) {
            $table->boolean('wants')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('rooms', fn (Blueprint $table) => $table->dropColumn(['mood', 'max_minutes', 'pick', 'pick_round']));
        Schema::table('members', fn (Blueprint $table) => $table->dropColumn('color'));
        Schema::table('votes', fn (Blueprint $table) => $table->dropColumn('wants'));
    }
};
