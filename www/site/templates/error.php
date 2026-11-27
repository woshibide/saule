<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style><?php readfile($kirby->root('assets') . '/css/main.css'); ?></style>
  <title>Page not found</title>
</head>
<body>
  <main class="error-page"><h1>Page not found</h1><a href="<?= esc($site->url(), 'attr') ?>">Home</a></main>
</body>
</html>
