<?php
/* ============ JOURNAL (quiz + mood + diary + keepsake) ============ */
$J = j_state();
$step = $jstep;
$view = $jview;
$nQ = count($QUIZ);
$act = page_url('journal');
$chr = $J['char'] ? $CH[$J['char']] : null;
$charName = $chr ? $chr['name'] : 'your chosen character';
$quizResult = $J['source'] === 'quiz' && $J['scores'];

/* which form (if any) the step buttons should submit, so typed text is saved before moving on */
$stepForm = null;
if ($step === 2 || $step === 3 || ($step === 1 && $view === 'quiz')) $stepForm = 'stepForm';

function j_done($J, $s)
{
    if ($s === 1) return (bool)$J['char'];
    if ($s === 2) return (bool)$J['mood'];
    if ($s === 3) return j_has_writing($J);
    return false;
}
?>
<!-- ============ JOURNAL ============ -->
<section class="page subpage alt journal-page active" data-page="journal" aria-label="Swapped Valley Journal">
  <?= leaves() ?>
  <div class="container journal-inner">
    <a class="back-btn" href="<?= e(page_url('home')) ?>">&larr; Back to Home</a>
    <p class="eyebrow text-center">Your story in the valley</p>
    <h2 class="center">Swapped Valley Journal</h2>
    <p class="sub center">Find your SWAPPED match, check in with your mood, and keep a memory of the movie.</p>

    <ol class="stepper" id="jStepper">
<?php foreach ([1 => 'Quiz', 2 => 'Mood', 3 => 'Diary', 4 => 'Keepsake'] as $s => $label):
    $enabled = j_can_go($J, $s);
    $cls = ($s === $step ? 'active' : (j_done($J, $s) && $s < 4 ? 'done' : ''));
    $inner = '<b>' . $s . '</b><span>' . e($label) . '</span>'; ?>
      <li<?= $cls ? ' class="' . $cls . '"' : '' ?>>
<?php if (!$enabled): ?>
        <button type="button" class="st" disabled><?= $inner ?></button>
<?php elseif ($stepForm): ?>
        <button type="submit" class="st" form="<?= $stepForm ?>" name="go" value="goto-<?= $s ?>" formnovalidate<?= $s === $step ? ' aria-current="step"' : '' ?>><?= $inner ?></button>
<?php else: ?>
        <a class="st" href="<?= e(j_url($s, $s === 1 ? $J['view1'] : null)) ?>"<?= $s === $step ? ' aria-current="step"' : '' ?>><?= $inner ?></a>
<?php endif; ?>
      </li>
<?php endforeach; ?>
    </ol>

<?php if ($step === 1): ?>
    <!-- STEP 1: QUIZ -->
    <div class="jpanel" data-panel="1">
<?php if ($view === 'quiz'):
    $qi = max(0, min($nQ - 1, (int)$J['qi']));
    $q = $QUIZ[$qi];
    $answered = count($J['answers']);
    $pct = (int)round($answered / $nQ * 100);
    $last = $qi === $nQ - 1;
    $okNow = isset($J['answers'][$qi]); ?>
      <form class="jcard" id="stepForm" method="post" action="<?= e($act) ?>">
        <input type="hidden" name="action" value="quiz">
        <button type="submit" name="go" value="save" class="visually-hidden" tabindex="-1" formnovalidate>Save</button>
        <div class="q-top"><span>Question <?= $qi + 1 ?> of <?= $nQ ?></span><span><?= $pct ?>% done</span></div>
        <div class="bar"><i style="width:<?= $pct ?>%"></i></div>
        <h3 id="qText"><?= e($q['q']) ?></h3>
        <div class="options" role="radiogroup" aria-labelledby="qText">
<?php foreach ($q['a'] as $i => $a): ?>
          <label class="opt-wrap">
            <input type="radio" class="opt-input" name="answer" value="<?= $i ?>" required<?= ($okNow && $J['answers'][$qi] === $i) ? ' checked' : '' ?>>
            <span class="opt"><span class="dot"></span><span><?= e($a['t']) ?></span></span>
          </label>
<?php endforeach; ?>
        </div>
        <div class="j-actions">
          <button class="btn btn-outline" type="submit" name="go" value="prev" formnovalidate<?= $qi === 0 ? ' disabled' : '' ?>>&larr; Previous</button>
<?php if (!$last): ?>
          <button class="btn btn-primary" type="submit" name="go" value="next">Next &rarr;</button>
<?php else: ?>
          <button class="btn btn-primary" type="submit" name="go" value="submit">&#10024; Submit Quiz</button>
<?php endif; ?>
        </div>
        <p class="skip">Don&rsquo;t want to take the quiz? <a class="linkbtn" href="<?= e(j_url(1, 'pick')) ?>">Choose a character myself</a></p>
      </form>

<?php elseif ($view === 'pick'): ?>
      <div class="jcard" id="pickView">
        <h3>Choose your character</h3>
        <p class="j-lead">Pick the SWAPPED character you want to write about.</p>
        <form method="post" action="<?= e($act) ?>">
          <input type="hidden" name="action" value="pick">
          <div class="pick-grid">
<?php foreach ($PICK_CHARS as $k): ?>
            <button type="submit" class="pick" name="char" value="<?= e($k) ?>"><div class="pi"><?= img_or_ph('images/' . $k . '.jpg', $CH[$k]['name'], $CH[$k]['name']) ?></div><span><?= e($CH[$k]['name']) ?></span></button>
<?php endforeach; ?>
          </div>
        </form>
        <a class="btn btn-outline" href="<?= e(j_url(1, ($J['char'] && $J['source'] === 'quiz') ? 'result' : 'quiz')) ?>">&larr; Back to the quiz</a>
      </div>

<?php else: /* result */ ?>
      <div class="jcard result" id="resultView">
        <div class="result-img"<?= has_img('images/' . $J['char'] . '.jpg') ? ' style="--bg:url(\'images/' . e($J['char']) . '.jpg\')"' : '' ?>><?= img_or_ph('images/' . $J['char'] . '.jpg', $chr['name'], $chr['name']) ?></div>
        <div class="result-body">
          <p class="eyebrow"><?= $quizResult ? 'Your SWAPPED match' : 'You chose' ?></p>
          <h3><?= e($chr['name']) ?></h3>
          <p class="r-tag"><?= e($chr['tag']) ?></p>
          <p class="r-desc"><?= e($chr['blurb']) ?></p>
<?php if ($quizResult): ?>
          <div class="bars">
<?php foreach ($J['scores']['order'] as $i => $k): ?>
            <div class="bar-row<?= $i === 0 ? ' top' : '' ?>"><span><?= e($CH[$k]['name']) ?></span><span class="track"><span class="fill" style="width:<?= (int)$J['scores']['pct'][$k] ?>%"></span></span><em><?= (int)$J['scores']['pct'][$k] ?>%</em></div>
<?php endforeach; ?>
          </div>
<?php else: ?>
          <div class="bars"></div>
<?php endif; ?>
          <div class="j-actions">
            <span class="right">
              <form class="inline-form" method="post" action="<?= e($act) ?>"><input type="hidden" name="action" value="retake"><button class="btn btn-outline" type="submit">&#8635; Retake Quiz</button></form>
              <a class="btn btn-outline" href="<?= e(j_url(1, 'pick')) ?>">Choose another</a>
            </span>
            <form class="inline-form" method="post" action="<?= e($act) ?>"><input type="hidden" name="action" value="advance"><button class="btn btn-primary" type="submit">Continue to Mood &rarr;</button></form>
          </div>
        </div>
      </div>
<?php endif; ?>
    </div>

<?php elseif ($step === 2): ?>
    <!-- STEP 2: MOOD -->
    <div class="jpanel" data-panel="2">
      <form class="jcard" id="stepForm" method="post" action="<?= e($act) ?>">
        <input type="hidden" name="action" value="mood">
        <button type="submit" name="go" value="save" class="visually-hidden" tabindex="-1" formnovalidate>Save</button>
        <h3>How are you feeling right now?</h3>
        <p class="j-lead">Tap the mood that fits you best.</p>
        <div class="mood-grid row row-cols-2 row-cols-md-4">
<?php foreach ($MOODS as $k => $m): ?>
          <label class="col mood-pick">
            <input type="radio" class="opt-input" name="mood" value="<?= e($k) ?>" required<?= $J['mood'] === $k ? ' checked' : '' ?>>
            <span class="mood"><span class="em"><?= $m['e'] ?></span><span><?= e($m['l']) ?></span></span>
          </label>
<?php endforeach; ?>
        </div>
        <p class="mood-now" aria-live="polite"><?= $J['mood'] ? 'You feel <b>' . e($MOODS[$J['mood']]['l'] . ' ' . $MOODS[$J['mood']]['e']) . '</b>' : 'No mood selected yet.' ?></p>
        <div class="j-actions">
          <button class="btn btn-outline" type="submit" name="go" value="back" formnovalidate>&larr; Back</button>
          <button class="btn btn-primary" type="submit" name="go" value="next">Continue to Diary &rarr;</button>
        </div>
      </form>
    </div>

<?php elseif ($step === 3): ?>
    <!-- STEP 3: DIARY -->
    <div class="jpanel" data-panel="3">
      <form class="jcard" id="stepForm" method="post" action="<?= e($act) ?>">
        <input type="hidden" name="action" value="diary">
        <h3>Reflection Diary</h3>
        <p class="j-lead">Write in your own words. Your answers appear on your keepsake card.</p>

        <div class="field">
          <label for="d1">1. How do you relate to <span class="char-name"><?= e($charName) ?></span>?
            <small>Write about a scene, personality trait, or experience from the movie that reminds you of your real life.</small></label>
          <textarea id="d1" name="d1" maxlength="900" placeholder="One thing that reminds me of my own life is&hellip;"><?= e($J['d'][0]) ?></textarea>
          <div class="count">Up to 900 characters</div>
        </div>

        <div class="field">
          <label for="d2">2. What lessons did you learn from the movie?
            <small>Share the lessons that inspired you, such as understanding others, teamwork, friendship, and self-acceptance.</small></label>
          <textarea id="d2" name="d2" maxlength="900" placeholder="The movie taught me that&hellip;"><?= e($J['d'][1]) ?></textarea>
          <div class="count">Up to 900 characters</div>
        </div>

        <div class="field">
          <label for="d3">3. What would you do if you experienced the same situation as <span class="char-name"><?= e($charName) ?></span>?
            <small>Imagine waking up in someone else&rsquo;s body. What happens next?</small></label>
          <textarea id="d3" name="d3" maxlength="900" placeholder="If I woke up swapped, I would&hellip;"><?= e($J['d'][2]) ?></textarea>
          <div class="count">Up to 900 characters</div>
        </div>

        <ul class="checklist" aria-label="Entry checklist">
          <li<?= $J['char'] ? ' class="ok"' : '' ?>>Character</li>
          <li<?= $J['mood'] ? ' class="ok"' : '' ?>>Mood</li>
          <li<?= j_has_writing($J) ? ' class="ok"' : '' ?>>At least one reflection</li>
        </ul>

        <div class="j-actions">
          <button class="btn btn-outline" type="submit" name="go" value="back">&larr; Back</button>
          <button class="btn btn-primary" type="submit" name="go" value="generate">&#10024; Generate Keepsake Card</button>
        </div>
      </form>
    </div>

<?php else: $m = $MOODS[$J['mood']]; ?>
    <!-- STEP 4: KEEPSAKE -->
    <div class="jpanel" data-panel="4">
      <article class="keepsake" id="keepsake" aria-label="Journal keepsake card">
        <h3 class="ks-title">SWAPPED VALLEY JOURNAL</h3>
        <p class="ks-date"><?= e($J['date']) ?></p>
        <div class="ks-hero">
          <div class="ks-photo"<?= has_img('images/' . $J['char'] . '.jpg') ? ' style="--bg:url(\'images/' . e($J['char']) . '.jpg\')"' : '' ?>><?= img_or_ph('images/' . $J['char'] . '.jpg', $chr['name'], $chr['name']) ?></div>
          <div>
            <p class="ks-label">Character</p>
            <p class="ks-name"><?= e($chr['name']) ?></p>
            <p class="ks-tag"><?= e($chr['tag']) ?></p>
            <p class="ks-pers"><?= e(j_personality($J)) ?></p>
            <p class="ks-mood"><span><?= $m['e'] ?></span> <span><?= e($m['l']) ?></span></p>
          </div>
        </div>
<?php foreach ([['Personal Reflection', 0], ['Lessons Learned', 1], ['If It Were Me&hellip;', 2]] as $sec):
    $t = trim($J['d'][$sec[1]]);
    if ($t !== ''): ?>
        <div class="ks-sec"><h4><?= $sec[0] ?></h4><p><?= e($t) ?></p></div>
<?php endif;
endforeach; ?>
        <p class="ks-foot">SWAPPED &bull; A Skydance Animation film &bull; Only on Netflix</p>
      </article>

      <input type="checkbox" id="copyToggle" class="visually-hidden" aria-label="Show reflection text to copy">
      <div class="ks-actions">
        <a class="btn btn-primary" href="download.php">&#11015; Download Card as Image</a>
        <label class="btn btn-outline" for="copyToggle" role="button">&#128203; Copy Reflection</label>
        <form class="inline-form" method="post" action="<?= e($act) ?>"><input type="hidden" name="action" value="reset"><button class="btn btn-outline" type="submit">&#10010; Create New Entry</button></form>
      </div>
      <div class="copy-panel">
        <p>Click inside the box, press <kbd>Ctrl</kbd> + <kbd>A</kbd> then <kbd>Ctrl</kbd> + <kbd>C</kbd> to copy your reflection.</p>
        <textarea readonly rows="9" aria-label="Your reflection as plain text"><?= e(j_entry_text($J)) ?></textarea>
      </div>
      <p class="text-center"><a class="linkbtn" href="<?= e(j_url(3)) ?>">&larr; Edit this entry</a></p>
    </div>
<?php endif; ?>

  </div>
</section>
