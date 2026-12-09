<!-- ============ HOME ============ -->
<section class="page hero active" data-page="home" aria-label="Home">
  <div class="hero-bg"<?= has_img('images/hero-bg.jpg') ? ' style="background-image:url(\'images/hero-bg.jpg\')"' : '' ?>></div>
  <div class="hero-overlay"></div>
  <?= leaves() ?>
  <div class="hero-inner">
    <p class="eyebrow">A Skydance Animation film &bull; Only on Netflix</p>
    <h1 class="logo-title">SWAPPED</h1>
    <p class="tagline">Transform Your Destiny.</p>
    <p class="intro">A tiny woodland creature and a majestic bird suddenly swap bodies, forcing them to team up to survive the wildest adventure of their lives.</p>
    <div class="btn-row d-flex flex-wrap justify-content-center">
      <a href="<?= e(page_url('trailer', ['play' => 1])) ?>" class="btn btn-primary">&#9654; Watch Trailer</a>
      <a href="<?= e(page_url('about')) ?>" class="btn btn-outline">Learn More</a>
    </div>
  </div>
</section>
