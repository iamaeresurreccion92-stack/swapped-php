<!-- ============ MOVIE INFO ============ -->
<?php
$INFO = [
    'Title' => 'Swapped', 'Genre' => 'Animation, Adventure, Comedy', 'Release date' => 'May 1, 2026 (Netflix)',
    'Director' => 'Nathan Greno', 'Screenplay' => 'Christian Magalhaes, Robert Snow', 'Music' => 'Siddhartha Khosla',
    'Studio' => 'Skydance Animation', 'Streaming platform' => 'Netflix', 'Runtime' => '1 h 42 min',
    'Rating' => 'PG', 'Tagline' => 'Transform Your Destiny.',
];
?>
<section class="page subpage active" data-page="info" aria-label="Movie information">
  <div class="container narrow">
    <a class="back-btn" href="<?= e(page_url('home')) ?>">&larr; Back to Home</a>
    <p class="eyebrow text-center">The details</p>
    <h2 class="center">Movie Info</h2>
    <dl class="info">
<?php foreach ($INFO as $k => $v): ?>
      <div><dt><?= e($k) ?></dt><dd><?= e($v) ?></dd></div>
<?php endforeach; ?>
    </dl>
    <p class="text-center btn-row d-flex flex-wrap justify-content-center">
      <a class="btn btn-primary" href="https://www.netflix.com/title/81749852" target="_blank" rel="noopener">Watch on Netflix</a>
    </p>
  </div>
</section>
