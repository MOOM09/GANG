<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('owner_websites', 'published_design')) {
            Schema::table('owner_websites', fn (Blueprint $t) => $t->json('published_design')->nullable());
        }
        if (!Schema::hasTable('features')) {
            Schema::create('features', function (Blueprint $t) {
                $t->id(); $t->string('key', 60)->unique(); $t->string('name'); $t->timestamps();
            });
        }
        if (!Schema::hasTable('owner_website_features')) {
            Schema::create('owner_website_features', function (Blueprint $t) {
                $t->foreignId('owner_website_id')->constrained()->cascadeOnDelete();
                $t->foreignId('feature_id')->constrained()->cascadeOnDelete();
                $t->boolean('enabled')->default(true); $t->primary(['owner_website_id', 'feature_id']);
            });
        }
        if (!Schema::hasTable('owner_website_pages')) {
            Schema::create('owner_website_pages', function (Blueprint $t) {
                $t->id(); $t->foreignId('owner_website_id')->constrained()->cascadeOnDelete();
                $t->string('slug', 60); $t->string('title', 120); $t->text('body'); $t->timestamps();
                $t->unique(['owner_website_id','slug']);
            });
        }
        if (!Schema::hasTable('owner_website_messages')) {
            Schema::create('owner_website_messages', function (Blueprint $t) {
                $t->id(); $t->foreignId('owner_website_id')->constrained()->cascadeOnDelete();
                $t->string('role', 12); $t->text('content'); $t->timestamps();
            });
        }
        if (!Schema::hasTable('owner_website_versions')) {
            Schema::create('owner_website_versions', function (Blueprint $t) {
                $t->id(); $t->foreignId('owner_website_id')->constrained()->cascadeOnDelete();
                $t->string('label', 150); $t->json('snapshot'); $t->timestamps();
            });
        }
        if (!Schema::hasTable('custom_feature_requests')) {
            Schema::create('custom_feature_requests', function (Blueprint $t) {
                $t->id(); $t->foreignId('owner_website_id')->constrained()->cascadeOnDelete();
                $t->text('description'); $t->string('status', 20)->default('pending');
                $t->text('review_notes')->nullable();
                $t->foreignId('reviewed_by')->nullable()->constrained('super_admins')->nullOnDelete();
                $t->timestamp('reviewed_at')->nullable(); $t->timestamps();
            });
        }
        // Existing tables must have the expected columns before marking this migration complete.
        $required = [
            'features' => ['id', 'key', 'name', 'created_at', 'updated_at'],
            'owner_website_features' => ['owner_website_id', 'feature_id', 'enabled'],
            'owner_website_pages' => ['id', 'owner_website_id', 'slug', 'title', 'body', 'created_at', 'updated_at'],
            'owner_website_messages' => ['id', 'owner_website_id', 'role', 'content', 'created_at', 'updated_at'],
            'owner_website_versions' => ['id', 'owner_website_id', 'label', 'snapshot', 'created_at', 'updated_at'],
            'custom_feature_requests' => ['id', 'owner_website_id', 'description', 'status', 'review_notes', 'reviewed_by', 'reviewed_at', 'created_at', 'updated_at'],
        ];
        foreach ($required as $table => $columns) {
            if (!Schema::hasColumns($table, $columns)) {
                throw new \RuntimeException('Incomplete Site Studio schema: '.$table);
            }
        }
        if (!Schema::hasColumn('bookings', 'owner_website_id')) {
            Schema::table('bookings', function (Blueprint $t) {
                $t->foreignId('owner_website_id')->nullable()->constrained('owner_websites')->nullOnDelete();
            });
        }
        foreach (['booking'=>'Online booking & payment', 'gallery'=>'Photo gallery', 'contact'=>'Contact & WhatsApp', 'maps'=>'Location', 'reviews'=>'Court ratings'] as $key=>$name) {
            if (!DB::table('features')->where('key', $key)->exists()) {
                DB::table('features')->insert(['key'=>$key,'name'=>$name,'created_at'=>now(),'updated_at'=>now()]);
            }
        }
    }
    public function down(): void
    {
        Schema::table('bookings', fn (Blueprint $t) => $t->dropConstrainedForeignId('owner_website_id'));
        foreach (['custom_feature_requests','owner_website_versions','owner_website_messages','owner_website_pages','owner_website_features','features'] as $table) Schema::dropIfExists($table);
        Schema::table('owner_websites', fn (Blueprint $t) => $t->dropColumn('published_design'));
    }
};
