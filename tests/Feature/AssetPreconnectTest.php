<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AssetPreconnectTest extends TestCase
{
    private const string DNS = '<link rel="dns-prefetch" href="https://static.example.test:8443">';

    private const string PRECONNECT = '<link rel="preconnect" href="https://static.example.test:8443" crossorigin>';

    public function test_public_pages_hint_only_the_asset_origin_by_default(): void
    {
        config(['app.asset_url' => 'https://Static.Example.test:8443/assets/v4?version=1#fragment']);

        foreach (['/', '/time', '/error'] as $path) {
            $this->get($path)->assertSuccessful()
                ->assertSeeInOrder(['<head>', self::DNS, self::PRECONNECT, '</head>'], false);
        }

        config(['app.debug' => false]);
        $this->get('/missing')->assertNotFound()->assertSeeInOrder([self::DNS, self::PRECONNECT], false);
    }

    public function test_filament_hints_precede_styles_on_login_and_dashboard(): void
    {
        config(['app.asset_url' => 'https://static.example.test:8443/assets', 'app.asset_preconnect' => true]);

        $order = ['<head>', self::DNS, self::PRECONNECT, '<meta charset=', '<style>'];

        $this->get('/admin/login')->assertSuccessful()->assertSeeInOrder($order, false);
        $this->actingAs(User::factory()->create())->get('/admin')->assertSuccessful()->assertSeeInOrder($order, false);
    }

    public function test_disabling_hints_applies_to_public_and_filament_pages(): void
    {
        config(['app.asset_url' => 'https://static.example.test:8443/assets', 'app.asset_preconnect' => false]);

        foreach (['/', '/admin/login'] as $path) {
            $this->get($path)->assertSuccessful()->assertDontSee(self::DNS, false)->assertDontSee(self::PRECONNECT, false);
        }
    }

    public function test_missing_invalid_or_credentialed_urls_emit_no_hints(): void
    {
        config(['app.asset_preconnect' => true]);

        foreach ([null, '', '/assets', '//static.example.test', 'https://bad host', 'ftp://static.example.test', 'https://user@static.example.test'] as $url) {
            config(['app.asset_url' => $url]);

            $this->assertSame('', trim(view('partials.asset-preconnect')->render()));
        }
    }

    public function test_http_origin_without_a_port_is_supported(): void
    {
        config(['app.asset_url' => 'http://localhost/assets', 'app.asset_preconnect' => true]);

        $this->view('partials.asset-preconnect')->assertSee('href="http://localhost"', false);
    }
}
