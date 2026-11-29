<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('subscriptions', 'owner_website_id')) {
            Schema::table('subscriptions', function (Blueprint $table) {
                $table->foreignId('owner_website_id')->nullable()->constrained('owner_websites')->nullOnDelete();
            });
        }
        foreach (['group_games'=>'Group games','subscriptions'=>'Recurring subscriptions'] as $key=>$name) {
            if (!DB::table('features')->where('key', $key)->exists()) {
                DB::table('features')->insert(['key'=>$key,'name'=>$name,'created_at'=>now(),'updated_at'=>now()]);
            }
        }
    }
    public function down(): void
    {
        DB::table('features')->whereIn('key',['group_games','subscriptions'])->delete();
        Schema::table('subscriptions', fn (Blueprint $table) => $table->dropConstrainedForeignId('owner_website_id'));
    }
};
