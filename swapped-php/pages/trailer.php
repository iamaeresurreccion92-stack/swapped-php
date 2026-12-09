<!-- ============ TRAILER ============ -->
<?php $playing = isset($_GET['play']); ?>
<section class="page subpage active" data-page="trailer" aria-label="Trailer">
  <div class="container narrow">
    <a class="back-btn" href="<?= e(page_url('home')) ?>">&larr; Back to Home</a>
    <p class="eyebrow text-center">Official trailer</p>
    <h2 class="center">SWAPPED | Official Trailer | Netflix</h2>
    <div class="video" id="videoBox">
<?php if ($playing): ?>
      <iframe src="https://www.youtube.com/embed/glgmAwRDP8s?autoplay=1&amp;rel=0" title="SWAPPED | Official Trailer | Netflix" allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>
<?php else: ?>
      <img src="https://img.youtube.com/vi/glgmAwRDP8s/maxresdefault.jpg" alt="SWAPPED official trailer thumbnail">
      <a class="play" href="<?= e(page_url('trailer', ['play' => 1])) ?>#videoBox" aria-label="Play trailer"><span>&#9654;</span></a>
<?php endif; ?>
    </div>
    <p class="text-center">Ollie and Ivy are sworn enemies &mdash; until a body swap forces them to become a team. Watch the official trailer from Netflix.</p>
    <p class="text-center"><a class="link" href="https://www.youtube.com/watch?v=glgmAwRDP8s" target="_blank" rel="noopener">Open on YouTube &rarr;</a></p>
  </div>
</section>
