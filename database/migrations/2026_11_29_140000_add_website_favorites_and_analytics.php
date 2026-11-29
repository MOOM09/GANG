<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('owner_website_favorites')) {
            Schema::create('owner_website_favorites', function (Blueprint $table) {
                $table->id();
                $table->foreignId('owner_website_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('court_id')->constrained()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['owner_website_id','user_id','court_id'], 'website_favorite_unique');
            });
        }
        foreach (['favorites'=>'Favorite courts','analytics'=>'Owner analytics'] as $key=>$name) {
            if (!DB::table('features')->where('key',$key)->exists()) {
                DB::table('features')->insert(['key'=>$key,'name'=>$name,'created_at'=>now(),'updated_at'=>now()]);
            }
        }
    }

    public function down(): void
    {
        DB::table('features')->whereIn('key',['favorites','analytics'])->delete();
        Schema::dropIfExists('owner_website_favorites');
    }
};
