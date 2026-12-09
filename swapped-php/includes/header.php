<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($TITLES[$page]) ?></title>
  <meta name="description" content="SWAPPED – a tiny woodland creature and a majestic bird swap bodies and must team up to survive. Streaming on Netflix.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;800&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
  <!-- Bootstrap CSS (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body data-page="<?= e($page) ?>">

<!-- Mobile menu switch (pure CSS: the hamburger is a label for this checkbox) -->
<input type="checkbox" id="navCheck" class="visually-hidden" aria-label="Toggle menu">

<!-- NAVIGATION (always visible) -->
<header class="site-nav" id="nav">
  <a href="<?= e(page_url('home')) ?>" class="brand" aria-label="SWAPPED home">SWAPPED</a>
  <label class="nav-toggle" for="navCheck" aria-label="Toggle menu"><span></span><span></span><span></span></label>
  <nav>
    <ul class="nav-menu" id="navMenu">
<?php foreach ($NAV as $key => $label): ?>
      <li><a href="<?= e(page_url($key)) ?>"<?= $key === $page ? ' class="active" aria-current="page"' : '' ?>><?= e($label) ?></a></li>
<?php endforeach; ?>
    </ul>
  </nav>
</header>

<main>
