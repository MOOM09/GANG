<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('gender', 24)->nullable()->after('phone');
        });

        Schema::table('group_games', function (Blueprint $table) {
            $table->string('gender_restriction', 16)->default('all')->after('max_players');
        });
    }

    public function down(): void
    {
        Schema::table('group_games', function (Blueprint $table) {
            $table->dropColumn('gender_restriction');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('gender');
        });
    }
};
