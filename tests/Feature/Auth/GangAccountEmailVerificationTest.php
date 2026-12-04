<?php
namespace Tests\Feature\Auth;

use App\Models\Admin;
use App\Models\SuperAdmin;
use App\Models\User;
use App\Services\AccountVerificationCodeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class GangAccountEmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function code($account, string $guard, string $channel, string $destination, bool $expired = false): void
    {
        DB::table('gang_verification_codes')->insert(['guard'=>$guard,'account_id'=>$account->id,'channel'=>$channel,'destination'=>$destination,'code_hash'=>Hash::make('123456'),'expires_at'=>$expired ? now()->subMinute() : now()->addMinutes(5),'attempts'=>0]);
    }

    public function test_unverified_player_is_blocked_and_code_is_single_use(): void
    {
        $user = User::factory()->unverified()->create();
        $this->code($user, 'web', 'email', $user->email);
        $this->actingAs($user, 'web')->get(route('courtbook.booking.create'))->assertRedirect(route('verification.notice'));
        $codes = app(AccountVerificationCodeService::class);
        $this->assertFalse($codes->verify($user, '111111'));
        $this->assertTrue($codes->verify($user, '123456'));
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $this->assertDatabaseMissing('gang_verification_codes', ['guard'=>'web','account_id'=>$user->id]);
    }

    public function test_owner_requires_both_codes_and_pending_approval_remains(): void
    {
        $super = SuperAdmin::create(['name'=>'Super','email'=>'super@example.test','password'=>Hash::make('password')]);
        $owner = Admin::create(['super_admin_id'=>$super->id,'name'=>'Owner','email'=>'owner@example.test','phone'=>'0791234567','business_name'=>'Facility','password'=>Hash::make('password'),'status'=>'pending']);
        $this->code($owner, 'admin', 'email', $owner->email);
        $this->code($owner, 'admin', 'phone', '+962791234567');
        $this->actingAs($owner, 'admin')->get(route('admin.pending'))->assertRedirect(route('admin.verification.notice'));
        $codes = app(AccountVerificationCodeService::class);
        $this->assertTrue($codes->verify($owner, '123456'));
        $this->get(route('admin.pending'))->assertRedirect(route('admin.verification.phone'));
        $this->post(route('admin.verification.phone.confirm'), ['otp'=>'123456'])->assertRedirect(route('admin.pending'));
        $this->assertNotNull($owner->fresh()->phone_verified_at);
        $this->assertSame('pending', $owner->fresh()->status);
    }

    public function test_expired_email_code_is_rejected(): void
    {
        $user = User::factory()->unverified()->create();
        $this->code($user, 'web', 'email', $user->email, true);
        $this->assertFalse(app(AccountVerificationCodeService::class)->verify($user, '123456'));
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }
}
