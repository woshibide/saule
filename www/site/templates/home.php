<?php
// Temporary keyboard specimen list, in display order.
$fonts = require $kirby->root('config') . '/fonts.php';
$introduction = $page->introduction()->homepageMarkdown();
$lastEdit = max($page->version('latest')->modified(), $site->version('latest')->modified());
$revisionDate = $lastEdit ? (new DateTimeImmutable('@' . $lastEdit))->setTimezone(new DateTimeZone('Europe/Amsterdam')) : null;
$fontStyles = [];
$email = $page->contactEmail();
$links = $page->links()->toStructure()->filter(static function ($link) {
    $scheme = parse_url($link->destination()->value(), PHP_URL_SCHEME);
    return $link->label()->isNotEmpty() && in_array($scheme, ['https', 'http'], true);
});
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="format-detection" content="email=no">
  <title><?= $site->title()->escape() ?></title>
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= esc($page->url(), 'attr') ?>">
  <meta property="og:title" content="<?= $page->socialTitle()->or($site->title())->escape('attr') ?>">
  <meta property="og:description" content="<?= $page->socialDescription()->or(html_entity_decode(strip_tags($introduction->value()), ENT_QUOTES | ENT_HTML5))->escape('attr') ?>">
  <meta property="og:image" content="<?= esc(url('home.png'), 'attr') ?>">
  <meta property="og:image:type" content="image/png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="<?= $page->socialImageAlt()->or('Screenshot of ' . $site->title() . '’s homepage')->escape('attr') ?>">
  <meta name="twitter:card" content="summary_large_image">
  <style>
    <?php foreach ($fonts as $family => [$file, $style, $weight]):
        $fontStyles[] = sprintf('%s %d var(--type-size)/1.25 "%s", serif', $style, $weight, $family);
        // Embed the initial face for the standalone screenshot renderer.
        $src = $family === array_key_first($fonts)
            ? 'data:font/woff2;base64,' . base64_encode(file_get_contents($kirby->root('assets') . '/fonts/' . $file))
            : url('assets/fonts/' . $file);
    ?>
    @font-face {
      font-family: "<?= $family ?>";
      font-style: <?= $style ?>;
      font-weight: <?= $weight ?>;
      <?php if ($family === 'EB Garamond'): ?>
      font-feature-settings: "onum", "pnum";
      <?php endif ?>
      src: url("<?= $src ?>") format("woff2");
    }
    <?php endforeach ?>
    :root { --page-font: <?= $fontStyles[0] ?>; }
    <?php readfile($kirby->root('assets') . '/css/main.css'); ?>
  </style>
</head>
<body>
  <main class="portfolio">
    <div class="profile">
      <div class="introduction"><?= $introduction ?></div>
      <?php if ($email->isNotEmpty() || $links->isNotEmpty()): ?>
      <div class="contact-details">
        <?php if ($email->isNotEmpty()): ?>
        <p><?= $email->escape() ?></p>
        <?php endif ?>
        <?php if ($links->isNotEmpty()): ?>
        <div class="links">
          <?php foreach ($links as $link): ?>
          <a href="<?= $link->destination()->escape('attr') ?>"<?= $link->destination()->isExternalWebLink() ? ' target="_blank" rel="noopener"' : '' ?>><?= $link->label()->escape() ?></a>
          <?php endforeach ?>
        </div>
        <?php endif ?>
      </div>
      <?php endif ?>
    </div>
    <?php if ($page->interviews()->isNotEmpty()): ?>
    <section class="interviews" aria-label="Selected activities">
      <?= $page->interviews()->homepageMarkdown() ?>
    </section>
    <?php endif ?>
  </main>
  <?php if ($revisionDate): ?>
  <footer class="revision">
    Information was last updated on the <time datetime="<?= $revisionDate->format('Y-m-d') ?>"><?= $revisionDate->format('jS \o\f F Y') ?></time>.
  </footer>
  <?php endif ?>
  <script type="module">
    const fonts = <?= json_encode($fontStyles, JSON_THROW_ON_ERROR) ?>;
    let index = 0;

    document.addEventListener('keydown', event => {
      if (event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;
      if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
      event.preventDefault();
      const step = event.key === 'ArrowRight' ? 1 : -1;
      index = (index + step + fonts.length) % fonts.length;
      document.documentElement.style.setProperty('--page-font', fonts[index]);
    });
  </script>
</body>
</html>
