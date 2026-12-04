<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) { $table->timestamp('phone_verified_at')->nullable(); });
        Schema::create('gang_verification_codes', function (Blueprint $table) {
            $table->id();
            $table->string('guard', 10);
            $table->unsignedBigInteger('account_id');
            $table->string('channel', 10);
            $table->string('destination', 255);
            $table->string('code_hash');
            $table->timestamp('expires_at');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->unique(['guard','account_id','channel'], 'gang_otp_account_channel_unique');
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('gang_verification_codes');
        Schema::table('admins', function (Blueprint $table) { $table->dropColumn('phone_verified_at'); });
    }
};
