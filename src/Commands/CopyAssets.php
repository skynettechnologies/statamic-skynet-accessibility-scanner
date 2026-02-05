<?php

namespace Skynettechnologies\SkynetAccessibilityScanner\Commands;

use Illuminate\Console\Command;
use Statamic\Console\RunsInPlease;
use Statamic\Extend\Manifest;
use Illuminate\Support\Facades\File;

class CopyAssets extends Command
{
    use RunsInPlease;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'skynet-accessibility-scanner:copy-assets';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Copy addon assets to the public/assets folder';

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle(Manifest $manifest)
    {
        $source = __DIR__ . '/../../resources/public';
        $destination = public_path('assets/skynetaccessibilityscanner');

        if (!File::exists($destination)) {
            File::makeDirectory($destination, 0755, true);
        }
        File::copyDirectory($source, $destination);
        $this->info('✅ Assets copied successfully to: ' . $destination);
    }
}
