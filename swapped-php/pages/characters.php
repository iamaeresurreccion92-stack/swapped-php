<!-- ============ CHARACTERS ============ -->
<section class="page subpage alt active" data-page="characters" aria-label="Characters">
  <div class="container">
    <a class="back-btn" href="<?= e(page_url('home')) ?>">&larr; Back to Home</a>
    <p class="eyebrow text-center">Meet the valley</p>
    <h2 class="center">Characters</h2>
    <p class="center sub">Click a character card to learn more.</p>
    <div class="cards">
<?php foreach ($CHARS as $key => $c): ?>
      <a class="card" href="#m-<?= e($key) ?>" aria-label="<?= e($c['name']) ?> – more info">
        <div class="card-img"><?= img_or_ph('images/' . $key . '.jpg', $c['name'], $c['name']) ?></div>
        <div class="card-body">
          <h3><?= e($c['name']) ?></h3>
          <p class="voice"><?= e($c['voice']) ?></p>
          <p><?= $c['card'] ?></p>
          <span class="more">Tap for more &rarr;</span>
        </div>
      </a>
<?php endforeach; ?>
    </div>
    <p class="text-center cta-row"><a class="btn btn-outline" href="<?= e(page_url('journal')) ?>">Which character are you? Take the quiz &rarr;</a></p>
  </div>
</section>

<?php
/* Character popups: opened with the CSS :target selector (no JavaScript) */
ob_start();
foreach ($CHARS as $key => $c): ?>
<div class="cmodal" id="m-<?= e($key) ?>" role="dialog" aria-modal="true" aria-labelledby="cm-<?= e($key) ?>-name">
  <a class="cmodal-bg" href="#x" aria-label="Close"></a>
  <div class="cmodal-box">
    <a class="cmodal-close" href="#x" aria-label="Close">&times;</a>
    <div class="cmodal-img"<?= has_img('images/' . $key . '.jpg') ? ' style="--bg:url(\'images/' . e($key) . '.jpg\')"' : '' ?>>
      <?= img_or_ph('images/' . $key . '.jpg', $c['name'], $c['name'], false) ?>
    </div>
    <div class="cmodal-body">
      <p class="eyebrow"><?= e($c['voice']) ?></p>
      <h3 id="cm-<?= e($key) ?>-name"><?= e($c['name']) ?></h3>
      <p class="cm-tag"><?= e($c['tag']) ?></p>
      <div class="cm-text">
<?php foreach ($c['text'] as $t): ?>
        <p><?= $t ?></p>
<?php endforeach; ?>
      </div>
<?php if (!empty($c['spoiler'])): ?>
      <details class="spoiler-box">
        <summary class="spoiler-btn"><span class="when-closed">&#9888; Reveal spoiler</span><span class="when-open">Hide spoiler</span></summary>
        <div class="spoiler">
          <?= img_or_ph($c['spoiler_img'], $c['spoiler_label'], $c['spoiler_label']) ?>
          <p><?= $c['spoiler'] ?></p>
        </div>
      </details>
<?php endif; ?>
    </div>
  </div>
</div>
<?php endforeach;
$overlay .= ob_get_clean();
