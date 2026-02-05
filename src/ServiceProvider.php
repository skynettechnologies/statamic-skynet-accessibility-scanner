<?php

namespace Skynettechnologies\SkynetAccessibilityScanner;

use Statamic\Providers\AddonServiceProvider;
use Skynettechnologies\SkynetAccessibilityScanner\Commands\CopyAssets;
use Statamic\Statamic;
use Statamic\Facades\CP\Nav;
use Illuminate\Support\Facades\File;
use Statamic\Facades\Permission;

class ServiceProvider extends AddonServiceProvider
{
    protected $routes = [
        'cp' => __DIR__ . '/../routes/cp.php',
    ];

    protected $commands = [
        CopyAssets::class,
    ];

    // Add CP assets here (Statamic 6 style)
    protected $cp = [
        'css' => [
            '/assets/skynetaccessibilityscanner/css/skynetaccessibilityscanner.css',
        ],
        'js' => [
            '/assets/skynetaccessibilityscanner/js/bootstrap.bundle.min.js',
            '/assets/skynetaccessibilityscanner/js/scanning-monitoring-app.js',
        ],
    ];

    public function boot()
    {
        parent::boot();

        // Register permission for the addon
        $this->registerPermissions();

        // Run after Statamic fully boots
        Statamic::booted(function () {
            $this->bootNavigation();
            $this->loadViewsFrom(__DIR__ . '/../resources/views', 'skynettechnologies/statamic-skynet-accessibility-scanner');

        });

        // After installation, publish default settings
        Statamic::afterInstalled(function ($command) {
            $command->call('vendor:publish', [
                '--tag' => 'skynettechnologies/statamic-skynet-accessibility-scanner-settings'
            ]);
        });
    }

    /**
     * Register the navigation item in the Control Panel Tools sidebar
     */
    protected function bootNavigation(): void
    {
        Nav::extend(function ($nav) {
            // Load inline SVG for icon, fallback to default 'alert'
            $svgPath = __DIR__ . '/../resources/public/images/logo.svg';
            $iconData = File::exists($svgPath) ? File::get($svgPath) : 'alert';

            $nav->create('SkynetAccessibility Scanner')
                ->can('skynettechnologies/statamic-skynet-accessibility-scanner.access')
                ->route('skynettechnologies/statamic-skynet-accessibility-scanner.settings')
                ->section('Tools')
                ->icon($iconData);
        });
    }

    /**
     * Register addon permission
     */
    protected function registerPermissions(): void
    {
        // Statamic 6 only needs the permission handle
        Permission::register('skynettechnologies/statamic-skynet-accessibility-scanner.access');
    }

    /**
     * Register CSS and JS assets
     */

    /**
     * Publish assets to public path
     */
    protected function bootPublishables(): self
    {
        parent::bootPublishables();

        $this->publishes([
            __DIR__ . '/../resources/public/css' => public_path('assets/skynetaccessibilityscanner/css'),
            __DIR__ . '/../resources/public/js' => public_path('assets/skynetaccessibilityscanner/js'),
            __DIR__ . '/../resources/public/images' => public_path('assets/skynetaccessibilityscanner/images'),
        ], 'skynettechnologies/statamic-skynet-accessibility-scanner-assets');

        return $this;
    }
}
