<?php

use Kirby\Cms\App;
use Kirby\Content\Field;
use Kirby\Toolkit\Dom;

$isExternalWebLink = static function (string $href): bool {
    $site = parse_url(site()->url());
    $url = parse_url($href);
    if (empty($url['host'])) {
        return false;
    }

    $siteScheme = $site['scheme'] ?? 'http';
    $scheme = strtolower($url['scheme'] ?? $siteScheme);
    if (!in_array($scheme, ['http', 'https'], true)) {
        return false;
    }

    $defaultPort = $scheme === 'https' ? 443 : 80;
    return strcasecmp($url['host'], $site['host'] ?? '') !== 0
        || $scheme !== $siteScheme
        || ($url['port'] ?? $defaultPort) !== ($site['port'] ?? $defaultPort);
};

App::plugin('saule/homepage-markdown', [
    'fieldMethods' => [
        'isExternalWebLink' => fn (Field $field): bool => $isExternalWebLink($field->value()),
        'homepageMarkdown' => function (Field $field) use ($isExternalWebLink): Field {
            $html = $field->markdown(['safe' => true]);
            if (!str_contains($html->value(), '<a ')) {
                return $html;
            }

            $dom = new Dom($html->value());
            foreach ($dom->query('//a[@href]') as $link) {
                if ($isExternalWebLink($link->getAttribute('href'))) {
                    $link->setAttribute('target', '_blank');
                    $link->setAttribute('rel', 'noopener');
                }
            }

            return $html->value($dom->toString());
        },
    ],
]);
