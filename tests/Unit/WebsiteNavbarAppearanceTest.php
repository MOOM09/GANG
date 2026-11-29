<?php

namespace Tests\Unit;

use App\Services\WebsiteAppearance;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class WebsiteNavbarAppearanceTest extends TestCase
{
    public function test_navbar_appearance_is_validated_and_can_override_by_screen(): void
    {
        $tokens = WebsiteAppearance::merge(['primary' => '#123456'], [
            'navbar_style' => 'transparent',
            'navbar_position' => 'sticky',
            'screens' => ['transaction' => ['navbar_style' => 'glass']],
        ]);
        $this->assertSame('#123456', $tokens['primary']);
        $this->assertStringContainsString('site-navbar_style-transparent', WebsiteAppearance::classes(WebsiteAppearance::resolve($tokens, 'home')));
        $classes = WebsiteAppearance::classes(WebsiteAppearance::resolve($tokens, 'transaction'));
        $this->assertStringContainsString('site-navbar_style-glass', $classes);
        $this->assertStringContainsString('site-navbar_position-sticky', $classes);
    }

    public function test_navbar_appearance_rejects_arbitrary_css(): void
    {
        $this->expectException(ValidationException::class);
        WebsiteAppearance::merge(null, ['navbar_style' => 'url(https://example.test)']);
    }
}
