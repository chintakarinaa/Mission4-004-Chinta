<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= esc($title) ?></title>
</head>

<body>
  <h1><?= esc($message) ?></h1>
  <p>Base URL: <?= base_url() ?></p>
  <p><a href="<?= base_url('hello') ?>">refresh</a></p>
</body>
</html>
