<?php

return [
    'debug' => false,
    'panel.install' => false,
    'cache.pages' => [
        'active' => true,
        'ignore' => static fn () => kirby()->path() !== 'home.png',
    ],
    'hooks' => [
        'page.update:after' => function ($newPage) {
            if ($newPage->isHomePage()) {
                kirby()->cache('tobimori.paparazzi')->flush();
            }
        },
    ],
];
