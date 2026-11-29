<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('owner_websites','design_tokens')) {
            Schema::table('owner_websites',fn (Blueprint $table)=>$table->json('design_tokens')->nullable());
        }
    }

    public function down(): void
    {
        Schema::table('owner_websites',fn (Blueprint $table)=>$table->dropColumn('design_tokens'));
    }
};
