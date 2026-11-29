<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('owner_website_offers')) Schema::create('owner_website_offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_website_id')->constrained()->cascadeOnDelete();
            $table->foreignId('court_id')->constrained()->cascadeOnDelete();
            $table->string('title', 120);
            $table->unsignedTinyInteger('percent');
            $table->date('starts_on');
            $table->date('ends_on');
            $table->timestamps();
        });
        if (!Schema::hasTable('owner_website_tournaments')) Schema::create('owner_website_tournaments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_website_id')->constrained()->cascadeOnDelete();
            $table->foreignId('court_id')->constrained()->cascadeOnDelete();
            $table->string('title',120);
            $table->text('description')->nullable();
            $table->dateTime('starts_at');
            $table->unsignedSmallInteger('capacity');
            $table->boolean('cancelled')->default(false);
            $table->timestamps();
        });
        if (!Schema::hasTable('owner_website_tournament_entries')) Schema::create('owner_website_tournament_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tournament_id')->constrained('owner_website_tournaments')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['tournament_id','user_id'],'website_tournament_player_unique');
        });
        foreach (['offers'=>'Discounts and offers','tournaments'=>'Tournament registration','chatbot'=>'Customer AI assistant','notifications'=>'Customer notifications'] as $key=>$name) {
            if (!DB::table('features')->where('key',$key)->exists()) DB::table('features')->insert(['key'=>$key,'name'=>$name,'created_at'=>now(),'updated_at'=>now()]);
        }
    }
    public function down(): void
    {
        DB::table('features')->whereIn('key',['offers','tournaments','chatbot','notifications'])->delete();
        Schema::dropIfExists('owner_website_tournament_entries');
        Schema::dropIfExists('owner_website_tournaments');
        Schema::dropIfExists('owner_website_offers');
    }
};
