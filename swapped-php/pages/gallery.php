<!-- ============ GALLERY ============ -->
<?php
$shown = [];   // pictures that really exist (only these open in the lightbox)
foreach ($GALLERY as $i => $g) {
    if (has_img($g[0])) $shown[] = $i;
}
?>
<section class="page subpage alt active" data-page="gallery" aria-label="Gallery">
  <div class="container">
    <a class="back-btn" href="<?= e(page_url('home')) ?>">&larr; Back to Home</a>
    <p class="eyebrow text-center">Stills &amp; art</p>
    <h2 class="center">Gallery</h2>
    <div class="gallery" id="gallery">
<?php foreach ($GALLERY as $i => $g):
    if (in_array($i, $shown, true)): ?>
      <a class="g-item" href="#lb<?= $i ?>"><?= img_or_ph($g[0], $g[1], $g[2]) ?></a>
<?php else: ?>
      <div class="g-item g-missing"><?= img_or_ph($g[0], $g[1], $g[2]) ?></div>
<?php endif;
endforeach; ?>
    </div>
  </div>
</section>

<?php
/* Lightbox: one overlay per picture, opened with :target; the arrows link to the neighbours */
ob_start();
$cnt = count($shown);
foreach ($shown as $pos => $i):
    $prev = $shown[($pos - 1 + $cnt) % $cnt];
    $next = $shown[($pos + 1) % $cnt]; ?>
<div class="lightbox" id="lb<?= $i ?>">
  <a class="lb-bg" href="#x" aria-label="Close"></a>
  <a class="lb-close" href="#x" aria-label="Close">&times;</a>
  <a class="lb-nav prev" href="#lb<?= $prev ?>" aria-label="Previous">&#8249;</a>
  <img src="<?= e($GALLERY[$i][0]) ?>" alt="<?= e($GALLERY[$i][1]) ?>">
  <a class="lb-nav next" href="#lb<?= $next ?>" aria-label="Next">&#8250;</a>
</div>
<?php endforeach;
$overlay .= ob_get_clean();
