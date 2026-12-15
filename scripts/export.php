<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\URL;

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

// Generate portable links for both Cloudflare preview URLs and custom domains.
$origin = 'https://sore.invalid';
URL::useOrigin($origin);
URL::forceScheme('https');
URL::useAssetOrigin($origin);

$directory = resource_path('pages');
if (!is_dir($directory)) {
    mkdir($directory, 0755, true);
}

foreach (['index' => 'home', '404' => 'errors.404'] as $file => $template) {
    $html = view($template, ['staticOrigin' => 'https://sorestudiocafe-demo.pages.dev'])->render();
    $html = str_replace($origin.'/', '/', $html);
    $html = str_replace($origin, '/', $html);
    $html = preg_replace('/[ \t]+$/m', '', $html);
    if (file_put_contents("$directory/$file.html", $html) === false) {
        throw new RuntimeException("Could not write $file.html");
    }
}
