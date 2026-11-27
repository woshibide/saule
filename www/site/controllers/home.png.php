<?php

use tobimori\Paparazzi\Controller;

// Paparazzi 0.3 declares an implicitly nullable parameter, deprecated since PHP 8.4.
// Limit deprecation suppression to autoloading that class.
$reporting = error_reporting(error_reporting() & ~E_DEPRECATED);
try {
    class_exists(Controller::class);
} finally {
    error_reporting($reporting);
}

$preview = Controller::create(width: 1200, height: 630);
$preview->setNodeModulePath(dirname(__DIR__, 3) . '/node_modules');

$chrome = getenv('PUPPETEER_EXECUTABLE_PATH');
if (!$chrome && PHP_OS_FAMILY === 'Darwin' && is_executable('/Applications/Chromium.app/Contents/MacOS/Chromium')) {
    $chrome = '/Applications/Chromium.app/Contents/MacOS/Chromium';
}
if ($chrome) {
    $preview->setChromePath($chrome);
}

return $preview();
