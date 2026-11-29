<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Booking;
use App\Models\Court;
use App\Models\GroupGame;
use App\Models\OwnerWebsite;
use App\Models\Sports;
use App\Models\SuperAdmin;
use App\Models\User;
use App\Notifications\TenantPasswordReset;
use App\Services\PhoneOtpService;
use App\Services\WebsiteDesign;
use App\Services\WebsiteOffers;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Mockery;
use Tests\TestCase;

class GangSiteStudioTest extends TestCase
{
    use RefreshDatabase;

    private Admin $owner;

    private SuperAdmin $super;

    private Court $court;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::fake('local');

        $this->super = SuperAdmin::create([
            'name' => 'Super',
            'email' => 'super-studio@example.test',
            'password' => bcrypt('secret'),
        ]);

        $this->owner = Admin::create([
            'super_admin_id' => $this->super->id,
            'name' => 'Owner',
            'email' => 'owner-studio@example.test',
            'password' => bcrypt('secret'),
            'business_name' => 'MO HUB',
            'status' => 'active',
            'phone' => '0790000000',
        ]);

        $sport = Sports::create(['name' => 'Football']);
        $this->court = Court::create([
            'admin_id' => $this->owner->id,
            'sport_id' => $sport->id,
            'name' => 'Football 11',
            'address' => 'Amman',
            'opening_time' => '08:00',
            'closing_time' => '23:00',
            'min_booking_minutes' => 60,
            'weekday_price' => 20,
            'weekend_price' => 25,
            'evening_price' => 30,
            'deposit_amount' => 5,
            'status' => 'approved',
        ]);
    }

    public function test_guests_and_regular_users_cannot_access_owner_or_super_admin_tools(): void
    {
        $this->get('/admin/site-studio')->assertRedirect(route('admin.login'));
        $this->get('/super-admin/site-studio')->assertRedirect(route('super_admin.login'));
    }

    public function test_owner_can_create_only_one_site_and_publish_html_with_booking_links(): void
    {
        $website = $this->createSite();

        $this->assertDatabaseCount('owner_websites', 1);
        $this->assertDatabaseCount('owner_website_sections', 1);
        $this->post(route('admin.site-studio.store'), [
            'name' => 'Another',
            'theme' => 'ocean',
        ])->assertRedirect(route('admin.site-studio.index'));
        $this->assertDatabaseCount('owner_websites', 1);
        $this->get('/sites/' . $website->slug)->assertNotFound();
        $this->post(route('admin.site-studio.publish'))->assertRedirect();
        $this->get('/sites/' . $website->slug)
            ->assertOk()
            ->assertSee('MO HUB')
            ->assertSee('/sites/' . $website->slug . '/book?court_id=' . $this->court->id, false)
            ->assertDontSee('<script', false);
        $website->refresh();
        $this->assertNotNull($website->trial_started_at);
        $this->assertNotNull($website->trial_ends_at);
        $this->assertTrue(
            $website->trial_started_at->copy()->addMonthsNoOverflow(3)->equalTo($website->trial_ends_at)
        );
        $this->assertTrue(Storage::disk('local')->exists($website->html_path));
    }

    public function test_super_admin_can_disable_enable_and_extend_subscription(): void
    {
        $website = $this->createPublishedSite();

        $this->actingAs($this->super, 'super_admin');
        $this->patch(route('super_admin.site-studio.toggle', $website))->assertRedirect();
        $this->get('/sites/' . $website->slug)->assertNotFound();
        $this->patch(route('super_admin.site-studio.toggle', $website))->assertRedirect();
        $this->get('/sites/' . $website->slug)->assertOk();
        $this->travel(7)->months();
        $this->get('/sites/' . $website->slug)->assertNotFound();
        $this->patch(route('super_admin.site-studio.renew', $website), [
            'paid_until' => now()->addMonth()->toDateString(),
        ])->assertRedirect();
        $this->get('/sites/' . $website->slug)->assertOk();
        $this->travelBack();
    }

    public function test_owner_cannot_edit_another_owners_sport_section(): void
    {
        $website = $this->createSite();

        $other = $this->createOtherOwner('other-studio@example.test', '0790000000', 'Other Business');
        $this->actingAs($other, 'admin');
        $this->patch(route('admin.site-studio.section', $website->sections()->first()->id), [
            'title' => 'Changed',
            'sort_order' => 1,
        ])->assertNotFound();
    }

    public function test_can_upload_five_images_but_not_six_for_one_sport(): void
    {
        $website = $this->createSite();

        $section = $website->sections()->firstOrFail();
        $pixel = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR4nGOYMGHCfwAGFAKwhArClQAAAABJRU5ErkJggg==');
        $five = [];
        for ($i = 0; $i < 5; $i++) {
            $five[] = UploadedFile::fake()->createWithContent("photo{$i}.png", $pixel);
        }

        $this->patch(route('admin.site-studio.section', $section), [
            'title' => 'Football',
            'sort_order' => 1,
            'images' => $five,
        ])->assertRedirect();
        $this->assertCount(5, $section->fresh()->images);
        $this->patch(route('admin.site-studio.section', $section), [
            'title' => 'Football',
            'sort_order' => 1,
            'images' => [UploadedFile::fake()->createWithContent('extra.png', $pixel)],
        ])->assertSessionHasErrors('images');
        $this->assertCount(5, $section->fresh()->images);
    }

    public function test_ai_generation_uses_verified_sport_ids_and_can_be_mocked(): void
    {
        $website = $this->createSite();

        config([
            'services.gemini.key' => 'fake-secret',
            'services.gemini.model' => 'gemini-2.5-flash',
        ]);
        $aiText = json_encode([
            'tagline' => 'تجربة رياضية جديدة',
            'intro' => 'ملاعبك في مكان واحد',
            'theme' => 'forest',
            'sections' => [
                [
                    'sport_id' => $this->court->sport_id,
                    'title' => 'كرة القدم',
                    'description' => 'حماس وتحدي',
                ],
            ],
        ], JSON_UNESCAPED_UNICODE);
        $this->fakeGeminiText($aiText);

        $this->post(route('admin.site-studio.generate'), ['direction' => 'Modern'])->assertRedirect();
        $this->assertSame('midnight', $website->fresh()->theme);
        $this->assertSame('كرة القدم', $website->sections()->firstOrFail()->title);
        Http::assertSentCount(1);
    }

    public function test_designer_ai_changes_remain_draft_until_published_and_can_be_restored(): void
    {
        $website = $this->createPublishedSite();

        $this->get(route('admin.site-studio.designer.index'))->assertOk();
        config([
            'services.gemini.key' => 'fake-secret',
            'services.gemini.model' => 'gemini-2.5-flash',
        ]);
        $response = [
            'reply' => 'Draft changed',
            'changes' => [
                'settings' => [
                    'theme' => 'ocean',
                    'tagline' => 'Fresh new design',
                ],
                'features' => ['gallery'], // A legacy model response cannot disable the standard package.
                'pages' => [
                    [
                        'slug' => 'about-us',
                        'title' => 'About us',
                        'body' => 'Our facility.',
                    ],
                ],
            ],
            'custom_request' => 'Tournament system',
        ];

        $this->fakeGeminiText(json_encode($response));

        $this->post(route('admin.site-studio.designer.prompt'), ['prompt' => 'Change theme and add an About page'])
            ->assertSessionHasNoErrors()
            ->assertRedirect();
        $this->assertSame('ocean', $website->fresh()->theme);
        $this->assertDatabaseCount('owner_website_messages', 2);
        $this->assertDatabaseCount('custom_feature_requests', 0);
        $this->assertSame(
            WebsiteDesign::DEFAULTS,
            app(WebsiteDesign::class)->enabled($website->fresh())
        );
        $this->get(route('gang.sites.show', $website->slug))
            ->assertOk()
            ->assertDontSee('Fresh new design');
        $this->get(route('gang.sites.page', [$website->slug, 'about-us']))->assertNotFound();
        $this->get(route('admin.site-studio.preview'))
            ->assertOk()
            ->assertSee('Fresh new design');
        $version = $website->versions()->where('label', 'Before AI edit')->firstOrFail();
        $this->post(route('admin.site-studio.publish'))->assertRedirect();
        $this->get(route('gang.sites.page', [$website->slug, 'about-us']))
            ->assertOk()
            ->assertSee('Our facility.');
        $this->post(route('admin.site-studio.designer.restore', $version->id))->assertRedirect();
        $this->assertSame('midnight', $website->fresh()->theme);
        $this->assertDatabaseCount('owner_website_pages', 0);
        $this->get(route('gang.sites.page', [$website->slug, 'about-us']))->assertOk();
        $this->post(route('admin.site-studio.publish'))->assertRedirect();
        $this->get(route('gang.sites.page', [$website->slug, 'about-us']))->assertNotFound();
    }

    public function test_site_booking_is_tenant_scoped_and_attributed(): void
    {
        $site = $this->createPublishedSite();

        $other = $this->createOtherOwner('other-tenant@example.test', '0790000001');
        $court = $this->createForeignCourt($other, 'Foreign court');
        $user = User::factory()->create();
        $this->actingAs($user, 'web');
        $this->get(route('gang.sites.book', $site->slug))
            ->assertOk()
            ->assertSee('Football 11')
            ->assertDontSee('Foreign court');
        $data = [
            'court_id' => $court->id,
            'booking_type' => 'individual',
            'booking_date' => now()->addDays(7)->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'duration_minutes' => 60,
        ];
        $this->postJson(route('gang.sites.book.store', $site->slug), $data)->assertNotFound();
        $data['court_id'] = $this->court->id;
        $this->postJson(route('gang.sites.book.store', $site->slug), $data)->assertCreated();
        $this->assertDatabaseHas('bookings', [
            'owner_website_id' => $site->id,
            'court_id' => $this->court->id,
            'user_id' => $user->id,
        ]);
        $this->get(route('gang.sites.bookings', $site->slug))
            ->assertOk()
            ->assertSee('Football 11');
        $stranger = User::factory()->create();
        $this->actingAs($stranger, 'web')->get(route('gang.sites.bookings', $site->slug))
            ->assertOk()
            ->assertDontSee('Football 11');
        $this->actingAs($this->owner, 'admin');
        $this->post(route('admin.site-studio.designer.features'), ['features' => ['gallery']])
            ->assertRedirect();
        $this->post(route('admin.site-studio.publish'))->assertRedirect();
        $this->actingAs($user, 'web')->get(route('gang.sites.book', $site->slug))->assertOk();
    }

    public function test_unsupported_features_and_foreign_versions_are_rejected(): void
    {
        $site = $this->createSite();

        $this->post(route('admin.site-studio.designer.features'), ['features' => ['arbitrary_script']])
            ->assertSessionHasErrors('features.0');
        $this->post(route('admin.site-studio.designer.features'), ['features' => ['gallery']])
            ->assertRedirect();
        $version = $site->versions()->create([
            'label' => 'Internal backup',
            'snapshot' => app(WebsiteDesign::class)->snapshot($site),
        ]);
        $other = $this->createOtherOwner('other-version@example.test', '0790000002');
        OwnerWebsite::create([
            'admin_id' => $other->id,
            'name' => 'Other',
            'slug' => 'other-site',
            'theme' => 'forest',
        ]);
        $this->actingAs($other, 'admin')->post(route('admin.site-studio.designer.restore', $version->id))
            ->assertNotFound();
    }

    public function test_studio_entry_opens_designer_and_settings_remain_accessible(): void
    {
        $this->actingAs($this->owner, 'admin');
        $this->get(route('admin.site-studio.index'))->assertOk();
        $this->createSite();
        $this->get(route('admin.site-studio.index'))
            ->assertRedirect(route('admin.site-studio.designer.index'));
        $this->get(route('admin.site-studio.settings'))->assertOk();
        $this->get(route('admin.site-studio.preview', ['screen' => 'courts']))
            ->assertOk()
            ->assertSee('Football 11');
    }

    public function test_studio_logo_returns_to_dashboard_and_settings_do_not_require_theme(): void
    {
        $this->actingAs($this->owner, 'admin');
        $this->get(route('admin.site-studio.index'))
            ->assertOk()
            ->assertDontSee('id="create-theme"', false);
        $this->post(route('admin.site-studio.store'), ['name' => 'MO HUB'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.site-studio.index'));
        $site = OwnerWebsite::where('admin_id', $this->owner->id)->firstOrFail();
        $this->assertSame('forest', $site->theme);
        $site->update(['theme' => 'ocean']);
        $this->get(route('admin.site-studio.designer.index'))
            ->assertOk()
            ->assertSee('class="studio-brand" href="' . route('admin.dashboard') . '"', false)
            ->assertSee(asset('courtbook-assets/images/gang-logo.png'), false);
        $this->get(route('admin.site-studio.settings'))
            ->assertOk()
            ->assertDontSee('id="edit-theme"', false);
        $this->put(route('admin.site-studio.update'), ['name' => 'MO HUB updated'])
            ->assertSessionHasNoErrors()
            ->assertRedirect();
        $this->assertSame('ocean', $site->fresh()->theme);
    }

    public function test_public_catalog_and_details_are_tenant_scoped(): void
    {
        $site = $this->createPublishedSite();

        $other = $this->createOtherOwner('catalog-other@example.test', '0790000002');
        $foreign = $this->createForeignCourt($other, 'Other facility court');
        $this->get(route('gang.sites.courts', $site->slug))
            ->assertOk()
            ->assertSee('Football 11')
            ->assertDontSee('Other facility court');
        $this->get(route('gang.sites.court', [$site->slug, $this->court->id]))
            ->assertOk()
            ->assertSee('Football 11');
        $this->get(route('gang.sites.court', [$site->slug, $foreign->id]))->assertNotFound();
        $user = User::factory()->create();
        $this->actingAs($user, 'web');
        $this->get(route('gang.sites.bookings', $site->slug))
            ->assertOk()
            ->assertDontSee('Other facility court');
        $this->getJson(route('gang.sites.availability', [
            $site->slug,
            $foreign->id,
            'date' => now()->addDays(7)->format('Y-m-d'),
        ]))->assertNotFound();
    }

    public function test_new_site_features_are_published_and_subscription_is_tenant_scoped(): void
    {
        $site = $this->createSite();

        $this->post(route('admin.site-studio.designer.features'), [
            'features' => ['booking', 'group_games', 'subscriptions'],
        ])->assertRedirect();
        $this->get(route('admin.site-studio.preview', ['screen' => 'games']))->assertOk();
        $this->post(route('admin.site-studio.publish'))->assertRedirect();
        $this->get(route('gang.sites.games', $site->slug))->assertOk();
        $other = $this->createOtherOwner('subscription-other@example.test', '0790000003');
        $foreign = $this->createForeignCourt($other, 'Foreign subscription court');
        $user = User::factory()->create();
        $this->actingAs($user, 'web');
        $this->get(route('gang.sites.subscriptions', $site->slug))
            ->assertOk()
            ->assertSee('Football 11')
            ->assertDontSee('Foreign subscription court');
        $payload = [
            'court_id' => $foreign->id,
            'start_date' => now()->addDays(7)->toDateString(),
            'duration_days' => 7,
            'weekdays' => [0, 2, 4],
            'start_time' => '10:00',
            'end_time' => '12:00',
        ];
        $this->postJson(route('gang.sites.subscriptions.store', $site->slug), $payload)
            ->assertNotFound();
        $payload['court_id'] = $this->court->id;
        $this->postJson(route('gang.sites.subscriptions.store', $site->slug), $payload)
            ->assertCreated();
        $this->assertDatabaseHas('subscriptions', [
            'owner_website_id' => $site->id,
            'court_id' => $this->court->id,
            'user_id' => $user->id,
        ]);
    }

    public function test_removed_favorites_cannot_be_enabled_or_accessed(): void
    {
        $site = $this->createSite();

        $this->post(route('admin.site-studio.designer.features'), ['features' => ['booking', 'favorites']])
            ->assertSessionHasErrors('features.1');
        $this->post(route('admin.site-studio.publish'))->assertRedirect();
        $snapshot = $site->fresh()->published_design;
        $snapshot['features'][] = 'favorites';
        $site->update(['published_design' => $snapshot]);
        $user = User::factory()->create(['phone_verified_at' => now()]);
        $this->actingAs($user, 'web')->get(route('gang.sites.favorites', $site->slug))
            ->assertNotFound();
        $this->post(route('gang.sites.favorites.update', [$site->slug, $this->court->id]), ['saved' => 1])
            ->assertNotFound();
        $this->assertDatabaseCount('owner_website_favorites', 0);
    }

    public function test_removed_features_are_filtered_from_legacy_versions_and_designer(): void
    {
        $site = $this->createSite();

        $design = app(WebsiteDesign::class);
        $removed = ['analytics', 'favorites', 'maps', 'offers', 'notifications', 'tournaments', 'reviews'];
        $snapshot = $design->snapshot($site);
        $snapshot['features'] = array_merge($snapshot['features'], $removed);
        $version = $site->versions()->create([
            'label' => 'Old design',
            'snapshot' => $snapshot,
        ]);
        $this->post(route('admin.site-studio.designer.restore', $version->id))->assertRedirect();
        $this->assertSame(
            [],
            array_values(array_intersect($removed, $design->enabled($site->fresh())))
        );
        $this->get(route('admin.site-studio.designer.index'))
            ->assertOk()
            ->assertSee('id="studio-pane-chat"', false)
            ->assertDontSee('id="studio-pane-features"', false)
            ->assertDontSee('id="studio-pane-pages"', false)
            ->assertSee('id="studio-pane-versions"', false)
            ->assertDontSee('id="studio-pane-requests"', false)
            ->assertSee(route('admin.site-studio.designer.restore', $version->id), false);
        $this->get(route('admin.site-studio.business.index'))
            ->assertRedirect(route('admin.site-studio.designer.index'));
    }

    public function test_dynamic_appearance_is_draft_only_until_publish_and_restores_legacy_version(): void
    {
        $site = $this->createPublishedSite();

        // Simulate a snapshot created by the previous release.
        $legacy = $site->fresh()->published_design;
        unset($legacy['settings']['design_tokens']);
        $site->update(['published_design' => $legacy]);
        $version = $site->versions()->create([
            'label' => 'Legacy version',
            'snapshot' => $legacy,
        ]);
        config([
            'services.gemini.key' => 'fake-secret',
            'site_studio.gemini_model' => 'gemini-2.5-flash',
        ]);
        $proposal = [
            'reply' => 'New design ready',
            'changes' => [
                'appearance' => [
                    'background' => '#111827',
                    'surface' => '#182335',
                    'primary' => '#A3FF12',
                    'text' => '#FFFFFF',
                    'font' => 'modern',
                    'hero' => 'center',
                    'cards' => 'compact',
                    'navigation' => 'stacked',
                    'footer' => 'compact',
                    'spacing' => 'compact',
                    'corners' => 'round',
                    'home_order' => 'courts_first',
                    'screens' => [
                        'courts' => ['cards' => 'list'],
                        'transaction' => ['primary' => '#22C55E'],
                    ],
                ],
                'sections' => [
                    [
                        'sport_id' => $this->court->sport_id,
                        'sort_order' => 1,
                    ],
                ],
            ],
        ];

        $this->fakeGeminiText(json_encode($proposal));

        $this->post(route('admin.site-studio.designer.prompt'), ['prompt' => 'Dark green centered website'])
            ->assertRedirect()
            ->assertSessionHasNoErrors();
        $this->assertSame('#111827', $site->fresh()->design_tokens['background']);
        $this->get(route('admin.site-studio.preview'))
            ->assertOk()
            ->assertSee('site-hero-center')
            ->assertSee('--bg:#111827', false);
        $this->get(route('admin.site-studio.preview', ['screen' => 'courts']))
            ->assertOk()
            ->assertSee('site-cards-list');
        $this->get(route('gang.sites.show', $site->slug))
            ->assertOk()
            ->assertDontSee('--bg:#111827', false);
        $this->post(route('admin.site-studio.publish'))->assertRedirect();
        $this->get(route('gang.sites.show', $site->slug))
            ->assertOk()
            ->assertSee('--bg:#111827', false);
        $this->get(route('gang.sites.courts', $site->slug))
            ->assertOk()
            ->assertSee('site-cards-list');
        $user = User::factory()->create();
        $this->actingAs($user, 'web')->get(route('gang.sites.book', $site->slug))
            ->assertOk()
            ->assertSee('--accent:#22C55E', false);
        $this->actingAs($this->owner, 'admin')->post(route('admin.site-studio.designer.restore', $version->id))
            ->assertRedirect();
        $this->assertNull($site->fresh()->design_tokens);
        $this->get(route('gang.sites.show', $site->slug))
            ->assertOk()
            ->assertSee('--bg:#111827', false);
        $this->post(route('admin.site-studio.publish'))->assertRedirect();
        $this->get(route('gang.sites.show', $site->slug))
            ->assertOk()
            ->assertDontSee('--bg:#111827', false);
    }

    public function test_appearance_rejects_css_injection_and_merges_partial_changes(): void
    {
        $site = $this->createSite();

        $design = app(WebsiteDesign::class);
        $design->apply($site, [
            'appearance' => [
                'background' => '#111111',
                'primary' => '#FFAA00',
                'screens' => ['courts' => ['cards' => 'list']],
            ],
        ]);
        $design->apply($site, [
            'appearance' => [
                'primary' => '#44FF88',
                'screens' => ['courts' => ['corners' => 'round']],
            ],
        ]);
        $this->assertSame('#111111', $site->fresh()->design_tokens['background']);
        $this->assertSame([
            'cards' => 'list',
            'corners' => 'round',
        ], $site->fresh()->design_tokens['screens']['courts']);
        config([
            'services.gemini.key' => 'fake-secret',
            'site_studio.gemini_model' => 'gemini-2.5-flash',
        ]);
        $proposal = [
            'reply' => 'Bad design',
            'changes' => [
                'appearance' => ['primary' => '#112233; background:url(https://example.test)'],
            ],
        ];

        $this->fakeGeminiText(json_encode($proposal));

        $this->post(route('admin.site-studio.designer.prompt'), ['prompt' => 'Change color'])
            ->assertSessionHasErrors('appearance.primary');
        $this->assertSame('#44FF88', $site->fresh()->design_tokens['primary']);
        $this->assertDatabaseCount('owner_website_messages', 0);
    }

    public function test_gemini_http_error_is_reported_without_changing_draft(): void
    {
        $site = $this->createSite();

        config([
            'services.gemini.key' => 'fake-secret',
            'site_studio.gemini_model' => 'gemini-2.5-flash',
        ]);
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'error' => ['message' => 'Sensitive provider detail'],
            ], 429),
        ]);
        $this->post(route('admin.site-studio.designer.prompt'), ['prompt' => 'Change the colors'])
            ->assertRedirect()
            ->assertSessionHas('error', fn ($value) =>
                str_contains($value, 'HTTP 429')
                && ! str_contains($value, 'Sensitive provider detail')
            );
        $this->assertNull($site->fresh()->design_tokens);
        $this->assertDatabaseCount('owner_website_messages', 0);
    }

    public function test_tenant_transactions_keep_site_routes_and_reject_foreign_records(): void
    {
        $site = $this->createSite();

        $this->post(route('admin.site-studio.designer.features'), [
            'features' => ['booking', 'group_games', 'subscriptions'],
        ])->assertRedirect();
        $this->post(route('admin.site-studio.publish'))->assertRedirect();
        $user = User::factory()->create();
        $this->actingAs($user, 'web');
        $payload = [
            'court_id' => $this->court->id,
            'booking_type' => 'individual',
            'booking_date' => now()->addDays(7)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'duration_minutes' => 60,
        ];
        $result = $this->post(route('gang.sites.book.store', $site->slug), $payload);
        $booking = Booking::where('owner_website_id', $site->id)->firstOrFail();
        $result->assertRedirect(route('gang.sites.payments.checkout', [$site->slug, $booking, 'deposit']));
        $this->get(route('gang.sites.bookings', $site->slug))
            ->assertOk()
            ->assertSee('/sites/' . $site->slug . '/bookings/' . $booking->id . '/payments/deposit', false);
        $this->get(route('gang.sites.payments.cancel', [$site->slug, $booking, 'deposit']))
            ->assertOk();
        $other = User::factory()->create();
        $this->actingAs($other, 'web')->get(route('gang.sites.payments.cancel', [$site->slug, $booking, 'deposit']))
            ->assertNotFound();
        $this->actingAs($user, 'web');
        $game = GroupGame::create([
            'admin_id' => $this->owner->id,
            'court_id' => $this->court->id,
            'title' => 'Tenant match',
            'game_date' => now()->addDays(8)->toDateString(),
            'start_time' => '12:00',
            'end_time' => '13:00',
            'max_players' => 10,
            'player_price' => 2,
            'status' => 'open',
        ]);
        $this->get(route('gang.sites.game', [$site->slug, $game]))
            ->assertOk()
            ->assertSee(route('gang.sites.game.join', [$site->slug, $game]), false);
        $this->get(route('gang.sites.my-subscriptions', $site->slug))
            ->assertOk()
            ->assertSee('<details class="site-menu site-account-menu">', false)
            ->assertSee('MO HUB')
            ->assertDontSee(__('YOUR COURTBOOK'));
        $this->get(route('gang.sites.show', $site->slug))
            ->assertOk()
            ->assertSee('<details class="site-menu site-account-menu">', false)
            ->assertSee(route('gang.sites.my-subscriptions', $site->slug, false), false);
    }

    public function test_tenant_login_returns_to_requested_site_and_rejects_external_redirects(): void
    {
        $site = $this->createPublishedSite();

        $user = User::factory()->create(['phone_verified_at' => now()]);
        $target = route('gang.sites.book', [
            'slug' => $site->slug,
            'court_id' => $this->court->id,
        ]);
        $this->get($target)->assertRedirect(route('gang.sites.login', $site->slug));
        $this->get(route('gang.sites.login', $site->slug))
            ->assertOk()
            ->assertSee(route('gang.sites.login.store', $site->slug), false);
        $this->post(route('gang.sites.login.store', $site->slug), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect($target);
        $this->assertAuthenticatedAs($user, 'web');
        $this->post(route('gang.sites.logout', $site->slug))
            ->assertRedirect(route('gang.sites.show', $site->slug));
        $this->assertGuest('web');
        $this->withSession(['url.intended' => 'https://example.org/escape'])
            ->post(route('gang.sites.login.store', $site->slug), [
                'email' => $user->email,
                'password' => 'password',
            ])->assertRedirect(route('gang.sites.show', $site->slug));
    }

    public function test_tenant_registration_and_phone_verification_share_player_account(): void
    {
        $site = $this->createPublishedSite();

        $otp = Mockery::mock(PhoneOtpService::class);
        $otp->shouldReceive('send')->once();
        $otp->shouldReceive('verify')->once()->andReturnUsing(function ($user, $code) {
            if ($code !== '123456') {
                return false;
            }
            $user->forceFill(['phone_verified_at' => now()])->save();
            return true;
        });
        $this->app->instance(PhoneOtpService::class, $otp);
        $this->get(route('gang.sites.register', $site->slug))->assertOk();
        $this->post(route('gang.sites.register.store', $site->slug), [
            'name' => 'Site Player',
            'email' => 'site-player@example.test',
            'phone' => '0791234567',
            'password' => 'StrongPassword12',
            'password_confirmation' => 'StrongPassword12',
        ])->assertRedirect(route('gang.sites.phone.verify', $site->slug));
        $user = User::where('email', 'site-player@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($user, 'web');
        $this->get(route('gang.sites.phone.verify', $site->slug))
            ->assertOk()
            ->assertSee(route('gang.sites.phone.confirm', $site->slug), false);
        $this->post(route('gang.sites.phone.confirm', $site->slug), ['otp' => '123456'])
            ->assertRedirect(route('gang.sites.show', $site->slug));
        $this->assertNotNull($user->fresh()->phone_verified_at);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_tenant_google_login_reuses_the_shared_account_and_returns_to_site(): void
    {
        $site = $this->createPublishedSite();

        Auth::shouldUse('web');
        config([
            'services.google.client_id' => 'test-id',
            'services.google.client_secret' => 'test-secret',
        ]);
        $user = User::factory()->create([
            'google_id' => 'test-google-id',
            'phone_verified_at' => now(),
        ]);
        $google = Mockery::mock(SocialiteUser::class);
        $google->shouldReceive('getId')->andReturn('test-google-id');
        $google->shouldReceive('getEmail')->andReturn($user->email);
        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('redirect')
            ->once()
            ->andReturn(redirect()->away('https://accounts.google.com/o/oauth2/auth'));
        $provider->shouldReceive('user')->once()->andReturn($google);
        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);
        $target = route('gang.sites.courts', $site->slug);
        $this->get(route('gang.sites.google', [
            'slug' => $site->slug,
            'next' => $target,
        ]))->assertRedirect('https://accounts.google.com/o/oauth2/auth');
        $this->get(route('auth.google.callback'))->assertRedirect($target);
        $this->assertAuthenticatedAs($user, 'web');
        $this->assertDatabaseCount('users', 1);
    }

    public function test_tenant_branding_and_existing_account_messages_are_neutral(): void
    {
        $site = $this->createPublishedSite();

        $this->get(route('gang.sites.show', $site->slug))
            ->assertOk()
            ->assertSee('<title>MO HUB</title>', false)
            ->assertDontSee('GANG · SPORT EXPERIENCES');
        Auth::shouldUse('web');
        $user = User::factory()->create(['phone_verified_at' => now()]);
        $this->get(route('gang.sites.register', $site->slug))
            ->assertOk()
            ->assertDontSee('One account for booking across GANG websites.');
        $this->post(route('gang.sites.register.store', $site->slug), [
            'name' => 'Existing Player',
            'email' => $user->email,
            'phone' => $user->phone,
            'password' => 'StrongPassword12',
            'password_confirmation' => 'StrongPassword12',
        ])->assertSessionHasErrors('email');
        $this->assertDatabaseCount('users', 1);
        $this->assertGuest('web');
    }

    public function test_tenant_password_reset_uses_shared_broker_and_tenant_link(): void
    {
        $site = $this->createPublishedSite();

        Auth::shouldUse('web');
        Notification::fake();
        $user = User::factory()->create();
        $this->get(route('gang.sites.password.request', $site->slug))->assertOk();
        $this->post(route('gang.sites.password.email', $site->slug), ['email' => $user->email])
            ->assertRedirect();
        $token = null;
        Notification::assertSentTo($user, TenantPasswordReset::class, function ($notice) use (&$token, $site, $user) {
            $token = $notice->token;
            return $notice->slug === $site->slug
                && str_contains($notice->toMail($user)->actionUrl, '/sites/' . $site->slug . '/reset-password/');
        });
        $this->get(route('gang.sites.password.reset', [
            'slug' => $site->slug,
            'token' => $token,
            'email' => $user->email,
        ]))->assertOk();
        $this->post(route('gang.sites.password.store', $site->slug), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'NewPassword123',
            'password_confirmation' => 'NewPassword123',
        ])->assertRedirect(route('gang.sites.login', $site->slug));
        $this->assertTrue(Hash::check('NewPassword123', $user->fresh()->password));
    }

    public function test_legacy_offers_do_not_discount_new_bookings(): void
    {
        $site = $this->createSite();

        $date = now()->addWeek()->startOfWeek(Carbon::MONDAY)->toDateString();
        $this->post(route('admin.site-studio.designer.features'), ['features' => ['booking', 'offers']])
            ->assertSessionHasErrors('features.1');
        $this->post(route('admin.site-studio.publish'))->assertRedirect();
        $snapshot = $site->fresh()->published_design;
        $snapshot['features'][] = 'offers';
        $site->update(['published_design' => $snapshot]);
        DB::table('owner_website_offers')->insert([
            'owner_website_id' => $site->id,
            'court_id' => $this->court->id,
            'title' => 'Old offer',
            'percent' => 25,
            'starts_on' => $date,
            'ends_on' => $date,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->get(route('gang.sites.offers', $site->slug))->assertNotFound();
        $this->assertSame(0, app(WebsiteOffers::class)->percent($this->court, $date));
        $this->assertDatabaseHas('owner_website_offers', ['title' => 'Old offer']);
    }

    public function test_tournaments_are_disabled_even_for_legacy_published_sites(): void
    {
        $site = $this->createSite();

        $this->post(route('admin.site-studio.designer.features'), ['features' => ['tournaments']])
            ->assertSessionHasErrors('features.0');
        $this->post(route('admin.site-studio.publish'))->assertRedirect();
        $snapshot = $site->fresh()->published_design;
        $snapshot['features'] = ['tournaments'];
        $site->update(['published_design' => $snapshot]);
        $id = DB::table('owner_website_tournaments')->insertGetId([
            'owner_website_id' => $site->id,
            'court_id' => $this->court->id,
            'title' => 'Old cup',
            'starts_at' => now()->addDays(10),
            'capacity' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $this->get(route('gang.sites.tournaments', $site->slug))->assertNotFound();
        $this->post(route('admin.site-studio.business.tournaments.store'), [])->assertNotFound();
        $this->get(route('admin.site-studio.business.tournaments.players', $id))->assertNotFound();
        $this->patch(route('admin.site-studio.business.tournaments.cancel', $id))->assertNotFound();
        $user = User::factory()->create(['phone_verified_at' => now()]);
        $this->actingAs($user, 'web')->post(route('gang.sites.tournaments.join', [$site->slug, $id]))
            ->assertNotFound();
        $this->assertDatabaseHas('owner_website_tournaments', [
            'id' => $id,
            'title' => 'Old cup',
        ]);
    }

    public function test_standard_package_is_automatic_for_new_and_legacy_sites(): void
    {
        $site = $this->createSite();

        $design = app(WebsiteDesign::class);
        $expected = ['booking', 'gallery', 'contact', 'group_games', 'subscriptions', 'chatbot'];
        $this->assertSame($expected, $design->enabled($site));
        $this->post(route('admin.site-studio.designer.features'), ['features' => []])
            ->assertRedirect();
        $this->assertSame($expected, $design->enabled($site->fresh()));
        $this->post(route('admin.site-studio.publish'))->assertRedirect();
        $snapshot = $site->fresh()->published_design;
        $snapshot['features'] = [];
        $site->update(['published_design' => $snapshot]);
        $this->assertSame($expected, $design->enabled($site->fresh(), true));
        $this->assertSame($expected, $design->publicSnapshot($site->fresh())['features']);
        $this->get(route('gang.sites.show', $site->slug))
            ->assertOk()
            ->assertSee(route('gang.sites.chatbot', $site->slug, false), false)
            ->assertDontSee(route('gang.sites.tournaments', $site->slug), false);
        $this->get(route('gang.sites.games', $site->slug))->assertOk();
        $this->post(route('admin.site-studio.designer.request'), ['description' => 'New module'])
            ->assertNotFound();
    }

    public function test_removed_custom_notices_are_unavailable_even_on_old_published_sites(): void
    {
        $site = $this->createSite();

        $this->post(route('admin.site-studio.designer.features'), ['features' => ['booking', 'notifications']])
            ->assertSessionHasErrors('features.1');
        $this->post(route('admin.site-studio.publish'))->assertRedirect();
        $snapshot = $site->fresh()->published_design;
        $snapshot['features'][] = 'notifications';
        $site->update(['published_design' => $snapshot]);
        $user = User::factory()->create(['phone_verified_at' => now()]);
        $this->post(route('admin.site-studio.business.notifications.store'), [
            'user_id' => $user->id,
            'message' => 'Disabled',
        ])->assertNotFound();
        $this->actingAs($user, 'web')->get(route('gang.sites.notifications', $site->slug))
            ->assertNotFound();
        $this->assertDatabaseCount('notifications', 0);
    }

    public function test_customer_chatbot_uses_only_public_data_from_current_facility(): void
    {
        $site = $this->createSite();

        $this->post(route('admin.site-studio.designer.features'), ['features' => ['chatbot']])
            ->assertRedirect();
        $this->post(route('admin.site-studio.publish'))->assertRedirect();
        $other = $this->createOtherOwner('other-ai@example.test', '0790000008');
        $court = $this->createForeignCourt($other, 'Foreign facility secret court');
        config([
            'services.gemini.key' => 'fake-key',
            'site_studio.gemini_model' => 'gemini-2.5-flash',
        ]);

        $this->fakeGeminiText('Football 11 is available for booking enquiries.');
        $this->get(route('gang.sites.show', $site->slug))
            ->assertOk()
            ->assertSee(route('gang.sites.chatbot', $site->slug, false), false);
        $this->get(route('gang.sites.chatbot', $site->slug))->assertOk();
        $this->post(route('gang.sites.chatbot.ask', $site->slug), ['question' => 'What courts are there?'])
            ->assertOk()
            ->assertSee('Football 11 is available');
        Http::assertSent(fn ($request) =>
            str_contains($request->body(), 'Football 11')
            && ! str_contains($request->body(), 'Foreign facility secret court')
        );
        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_newly_approved_sport_appears_on_published_website_without_republish(): void
    {
        $site = $this->createPublishedSite();

        $sport = Sports::create(['name' => 'Tennis']);
        $court = $this->court->replicate();
        $court->sport_id = $sport->id;
        $court->name = 'Fresh tennis court';
        $court->status = 'pending';
        $court->save();
        $this->get(route('gang.sites.courts', $site->slug))
            ->assertOk()
            ->assertDontSee('Fresh tennis court');
        $court->update(['status' => 'approved']);
        $this->get(route('gang.sites.courts', $site->slug))
            ->assertOk()
            ->assertSee('Fresh tennis court');
        $this->get(route('gang.sites.court', [$site->slug, $court->id]))
            ->assertOk()
            ->assertSee('Fresh tennis court');
    }

    public function test_tenant_demo_payment_updates_shared_booking_and_payment_records(): void
    {
        $site = $this->createPublishedSite();

        // The demo gateway deliberately works only in the local environment.
        // DB configuration remains the test suite's in-memory SQLite connection.
        $this->app->instance('env', 'local');
        $this->withoutMiddleware(ValidateCsrfToken::class);
        config([
            'payments.gateway' => 'demo',
            'payments.demo_enabled' => true,
        ]);
        $user = User::factory()->create(['phone_verified_at' => now()]);
        $this->actingAs($user, 'web')->postJson(route('gang.sites.book.store', $site->slug), [
            'court_id' => $this->court->id,
            'booking_type' => 'individual',
            'booking_date' => now()->addDays(7)->toDateString(),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'duration_minutes' => 60,
        ])->assertCreated();
        $booking = Booking::where('owner_website_id', $site->id)->firstOrFail();
        $this->get(route('gang.sites.payments.checkout', [$site->slug, $booking, 'deposit']))
            ->assertOk();
        $this->post(route('gang.sites.payments.demo', [$site->slug, $booking, 'deposit']), ['outcome' => 'success'])
            ->assertRedirect(route('gang.sites.payments.success', [$site->slug, $booking, 'deposit']));
        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'booking_status' => 'confirmed',
            'owner_website_id' => $site->id,
        ]);
        $this->assertDatabaseHas('payments', [
            'booking_id' => $booking->id,
            'status' => 'successful',
            'payment_stage' => 'deposit',
        ]);
        $this->get(route('gang.sites.payments.success', [$site->slug, $booking, 'deposit']))
            ->assertOk();
    }

    private function createSite(): OwnerWebsite
    {
        $this->actingAs($this->owner, 'admin');

        $this->post(route('admin.site-studio.store'), [
            'name' => 'MO HUB',
            'theme' => 'midnight',
        ])->assertRedirect(route('admin.site-studio.index'));

        return OwnerWebsite::where('admin_id', $this->owner->id)->firstOrFail();
    }

    private function createPublishedSite(): OwnerWebsite
    {
        $site = $this->createSite();

        $this->post(route('admin.site-studio.publish'))->assertRedirect();

        return $site;
    }

    private function createOtherOwner(string $email, string $phone, string $businessName = 'Other'): Admin
    {
        return Admin::create([
            'super_admin_id' => $this->super->id,
            'phone' => $phone,
            'name' => 'Other',
            'email' => $email,
            'password' => bcrypt('secret'),
            'business_name' => $businessName,
            'status' => 'active',
        ]);
    }

    private function createForeignCourt(Admin $owner, string $name): Court
    {
        $court = $this->court->replicate();
        $court->admin_id = $owner->id;
        $court->name = $name;
        $court->save();

        return $court;
    }

    private function fakeGeminiText(string $text): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => $text],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);
    }
}
