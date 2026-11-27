<?php

use Kirby\Cms\App;

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
require $root . '/kirby/bootstrap.php';
$seed = __DIR__ . '/release-seed';
$content = $root . '/content';
if (!is_dir($content) && !mkdir($content, 0775, true)) {
    throw new RuntimeException('Cannot initialize content directory');
}
// An interrupted first deployment may be retried. Preserve every existing file.
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($seed, FilesystemIterator::SKIP_DOTS)) as $file) {
    $path = $content . substr($file->getPathname(), strlen($seed));
    if (file_exists($content . '/.portfolio-initialized')) {
        break;
    }
    if (file_exists($path) || !$file->isFile()) {
        continue;
    }
    if (!is_dir(dirname($path))) {
        mkdir(dirname($path), 0775, true);
    }
    $temp = tempnam(dirname($path), '.seed-');
    if (!copy($file->getPathname(), $temp) || !link($temp, $path)) {
        throw new RuntimeException('Content seed failed');
    }
    unlink($temp);
}
touch($content . '/.portfolio-initialized');
$app = new App(['roots' => ['index' => $root]]);
$app->cache('pages')->flush();
$email = getenv('PORTFOLIO_EDITOR_EMAIL');
$password = getenv('PORTFOLIO_EDITOR_PASSWORD');
if ($email && $password && !$app->users()->findBy('email', $email)) {
    $app->impersonate('kirby');
    $app->users()->create(['email' => $email, 'password' => $password, 'role' => 'editor']);
}
