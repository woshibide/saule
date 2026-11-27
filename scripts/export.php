<?php

use Kirby\Cms\App;
use Kirby\Filesystem\Dir;

if (PHP_SAPI !== 'cli') {
    exit(1);
}

$root = dirname(__DIR__) . '/www';
require $root . '/kirby/bootstrap.php';
$url = rtrim(getenv('SITE_URL') ?: '', '/');
if (!filter_var($url, FILTER_VALIDATE_URL) || parse_url($url, PHP_URL_SCHEME) !== 'https'
    || array_intersect(['user', 'pass', 'query', 'fragment'], array_keys(parse_url($url)))) {
    throw new InvalidArgumentException('Set SITE_URL to the full HTTPS preview URL.');
}

$app = new App([
    'roots' => ['index' => $root],
    'urls' => ['index' => $url],
    'options' => ['cache.pages' => false, 'panel' => false, 'api' => false],
]);
$out = $root . '/dist';
Dir::remove($out);
Dir::make($out);
$home = $app->site()->homePage()->render();
file_put_contents($out . '/index.html', $home);
file_put_contents($out . '/404.html', $app->site()->errorPage()->render());
file_put_contents($out . '/robots.txt', "User-agent: *\nDisallow: /\n");
touch($out . '/.nojekyll');

// Only ship the typefaces used by this release, including their licenses.
foreach (require $root . '/site/config/fonts.php' as [$file]) {
    $family = dirname($file);
    Dir::copy($root . '/assets/fonts/' . $family, $out . '/assets/fonts/' . $family);
}
