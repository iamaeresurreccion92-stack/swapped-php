<?php
/* ------------------------------------------------------------------
   SWAPPED VALLEY JOURNAL: server-side logic (PHP sessions + forms)
   State lives in $_SESSION['j'] (the PHP version of the old "st" object).
   ------------------------------------------------------------------ */

function j_fresh()
{
    return [
        'max' => 1,          // highest step reached
        'qi' => 0,           // current quiz question
        'answers' => [],     // question index => chosen answer index
        'char' => null,
        'source' => null,    // 'quiz' or 'manual'
        'scores' => null,    // ['tot'=>, 'pct'=>, 'order'=>]
        'mood' => null,
        'd' => ['', '', ''],
        'date' => '',
        'view1' => 'quiz',   // which screen step 1 shows: quiz | pick | result
    ];
}

function j_state()
{
    if (!isset($_SESSION['j']) || !is_array($_SESSION['j'])) {
        $_SESSION['j'] = j_fresh();
    }
    return $_SESSION['j'];
}

function j_has_writing($J)
{
    foreach ($J['d'] as $t) {
        if (trim($t) !== '') return true;
    }
    return false;
}

function j_can_go($J, $s)
{
    return $s === 1 || ($J['char'] && $s <= $J['max']);
}

function j_flash($msg)
{
    $_SESSION['flash'] = $msg;
}

function j_url($step = 1, $view = null)
{
    $q = ['page' => 'journal', 'step' => $step];
    if ($view) $q['view'] = $view;
    return 'index.php?' . http_build_query($q) . '#jStepper';
}

function j_redirect($step = 1, $view = null)
{
    header('Location: ' . j_url($step, $view));
    exit;
}

function j_personality($J)
{
    global $CH;
    if (!$J['char']) return '';
    $c = $CH[$J['char']];
    if ($J['source'] === 'quiz' && $J['scores']) {
        return 'Quiz result: ' . $c['name'] . ' — ' . $c['tag'] . ' (' . $J['scores']['pct'][$J['char']] . '% match)';
    }
    return 'Chosen character: ' . $c['name'] . ' — ' . $c['tag'];
}

/* Plain-text version of the entry (used by "Copy Reflection") */
function j_entry_text($J)
{
    global $CH, $MOODS;
    $m = $MOODS[$J['mood']];
    $c = $CH[$J['char']];
    $out = ['SWAPPED VALLEY JOURNAL', 'Date: ' . $J['date'], 'Character: ' . $c['name'] . ' — ' . $c['tag'], j_personality($J), 'Mood: ' . $m['e'] . ' ' . $m['l']];
    $labels = ['How I relate to ' . $c['name'] . ':', 'Lessons I learned:', 'If it were me:'];
    foreach ($J['d'] as $i => $t) {
        if (trim($t) !== '') {
            $out[] = '';
            $out[] = $labels[$i];
            $out[] = trim($t);
        }
    }
    return implode("\n", $out);
}

/* Add up the quiz points exactly like before: 2 points for the main match, 1 for the second. */
function j_score($answers)
{
    global $QUIZ, $QUIZ_CHARS;
    $tot = [];
    $firsts = [];
    foreach ($QUIZ_CHARS as $k) {
        $tot[$k] = 0;
        $firsts[$k] = 0;
    }
    foreach ($answers as $qi => $ai) {
        foreach ($QUIZ[$qi]['a'][$ai]['s'] as $k => $pts) {
            $tot[$k] += $pts;
            if ($pts >= 2) $firsts[$k]++;
        }
    }
    $sum = array_sum($tot) ?: 1;
    $order = $QUIZ_CHARS;
    usort($order, function ($a, $b) use ($tot, $firsts, $QUIZ_CHARS) {
        return ($tot[$b] <=> $tot[$a])
            ?: ($firsts[$b] <=> $firsts[$a])
            ?: (array_search($a, $QUIZ_CHARS) <=> array_search($b, $QUIZ_CHARS));
    });
    $pct = [];
    foreach ($QUIZ_CHARS as $k) {
        $pct[$k] = (int)round($tot[$k] / $sum * 100);
    }
    return ['tot' => $tot, 'pct' => $pct, 'order' => $order];
}

/* Handles every form posted by the Journal, then redirects (so refresh never re-submits). */
function j_handle_post()
{
    global $QUIZ, $PICK_CHARS, $MOODS;
    $J = j_state();
    $action = $_POST['action'] ?? '';
    $go = $_POST['go'] ?? '';
    $n = count($QUIZ);
    $step = 1;
    $view = null;

    switch ($action) {
        case 'quiz':
            $qi = max(0, min($n - 1, (int)$J['qi']));
            if (isset($_POST['answer']) && ctype_digit((string)$_POST['answer']) && (int)$_POST['answer'] < 5) {
                $J['answers'][$qi] = (int)$_POST['answer'];
            }
            $view = 'quiz';
            if ($go === 'prev') {
                if ($qi > 0) $J['qi'] = $qi - 1;
            } elseif ($go === 'next') {
                if (!isset($J['answers'][$qi])) {
                    j_flash('Please choose an answer first.');
                } elseif ($qi < $n - 1) {
                    $J['qi'] = $qi + 1;
                }
            } elseif ($go === 'submit') {
                $missing = null;
                for ($i = 0; $i < $n; $i++) {
                    if (!isset($J['answers'][$i])) { $missing = $i; break; }
                }
                if ($missing !== null) {
                    $J['qi'] = $missing;
                    j_flash('Please answer question ' . ($missing + 1) . ' first.');
                } else {
                    $J['scores'] = j_score($J['answers']);
                    $J['char'] = $J['scores']['order'][0];
                    $J['source'] = 'quiz';
                    $J['max'] = min($J['max'], 3);
                    $view = 'result';
                }
            }
            break;

        case 'pick':
            $k = $_POST['char'] ?? '';
            if (in_array($k, $PICK_CHARS, true)) {
                $J['char'] = $k;
                $J['source'] = 'manual';
                $J['scores'] = null;
                $J['max'] = min($J['max'], 3);
                $view = 'result';
            } else {
                $view = 'pick';
            }
            break;

        case 'retake':
            $J['answers'] = [];
            $J['qi'] = 0;
            $J['char'] = null;
            $J['source'] = null;
            $J['scores'] = null;
            $J['max'] = min($J['max'], 3);
            $view = 'quiz';
            break;

        case 'mood':
            $step = 2;
            if (isset($_POST['mood']) && isset($MOODS[$_POST['mood']])) {
                if ($J['mood'] !== $_POST['mood']) $J['max'] = min($J['max'], 3);
                $J['mood'] = $_POST['mood'];
            }
            if ($go === 'back') {
                $step = 1;
            } elseif ($go === 'next') {
                if ($J['mood']) { $step = 3; $J['max'] = max($J['max'], 3); }
                else j_flash('Please pick a mood first.');
            }
            break;

        case 'diary':
            $step = 3;
            foreach ([1, 2, 3] as $i) {
                $txt = (string)($_POST['d' . $i] ?? '');
                $txt = str_replace("\r\n", "\n", $txt);
                $txt = mb_substr($txt, 0, 900);
                if ($J['d'][$i - 1] !== $txt) $J['max'] = min($J['max'], 3);
                $J['d'][$i - 1] = $txt;
            }
            if ($go === 'back') {
                $step = 2;
            } elseif ($go === 'generate') {
                if (!($J['char'] && $J['mood'] && j_has_writing($J))) {
                    j_flash('Choose a character, a mood and write at least one reflection.');
                } else {
                    $J['date'] = date('F j, Y');
                    $J['max'] = max($J['max'], 4);
                    $step = 4;
                }
            }
            break;

        case 'advance':   // "Continue to Mood" on the result screen
            if ($J['char']) {
                $J['max'] = max($J['max'], 2);
                $step = 2;
            }
            break;

        case 'reset':
            $_SESSION['j'] = j_fresh();
            j_flash('Fresh page! Your new journal entry is ready.');
            j_redirect(1, 'quiz');
            break;
    }

    // stepper buttons inside a form: "goto-N" saves the form first, then moves
    if (strpos($go, 'goto-') === 0) {
        $target = (int)substr($go, 5);
        if ($target >= 1 && $target <= 4 && j_can_go($J, $target)) {
            $step = $target;
        } elseif ($target >= 1 && $target <= 4) {
            j_flash('Finish the earlier steps first.');
        }
        if ($action === 'quiz') $view = $J['view1'];
    }

    if ($step === 1 && $view) $J['view1'] = $view;
    $_SESSION['j'] = $J;
    j_redirect($step, $step === 1 ? $J['view1'] : null);
}

/* Checks the address of a Journal page BEFORE any HTML is sent.
   Returns [step, view]. Steps that are not unlocked yet send the visitor back. */
function j_guard_get()
{
    global $QUIZ_CHARS;
    $J = j_state();
    $step = (int)($_GET['step'] ?? 1);
    if ($step < 1 || $step > 4) $step = 1;
    if (!j_can_go($J, $step)) j_redirect(1, $J['view1']);
    if ($step === 4 && !($J['char'] && $J['mood'] && j_has_writing($J) && $J['date'] !== '')) {
        j_redirect($J['char'] && $J['max'] >= 3 ? 3 : 1, $J['view1']);
    }
    $view = null;
    if ($step === 1) {
        $view = $_GET['view'] ?? $J['view1'];
        if (!in_array($view, ['quiz', 'pick', 'result'], true)) $view = 'quiz';
        if ($view === 'result' && !$J['char']) $view = 'quiz';
        $J['view1'] = $view;
        $_SESSION['j'] = $J;
    }
    return [$step, $view];
}
