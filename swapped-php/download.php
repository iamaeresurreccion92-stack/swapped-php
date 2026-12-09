<?php

date_default_timezone_set('Asia/Manila');
session_start();
require __DIR__ . '/includes/data.php';
require __DIR__ . '/includes/helpers.php';
require __DIR__ . '/includes/journal.php';

$J = j_state();
if (!($J['char'] && $J['mood'] && j_has_writing($J) && $J['date'] !== '')) {
    header('Location: index.php?page=journal');
    exit;
}

$FONT_BOLD = __DIR__ . '/fonts/Poppins-Bold.ttf';
$FONT_MED  = __DIR__ . '/fonts/Poppins-Medium.ttf';

$c = $CH[$J['char']];
$m = $MOODS[$J['mood']];

/* ---------- small drawing helpers ---------- */
function col($im, $hex, $alpha = 0)
{
    $hex = ltrim($hex, '#');
    return imagecolorallocatealpha($im, hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2)), $alpha);
}

function tw($font, $size, $text, $spacing = 0)
{
    if ($spacing == 0) {
        $b = imagettfbbox($size, 0, $font, $text);
        return abs($b[2] - $b[0]);
    }
    // letter-spaced text: add up each letter's advance, exactly like put() draws it
    $bp = imagettfbbox($size, 0, $font, '|');
    $barW = abs($bp[2] - $bp[0]);
    $total = 0;
    $len = mb_strlen($text);
    for ($i = 0; $i < $len; $i++) {
        $b = imagettfbbox($size, 0, $font, mb_substr($text, $i, 1) . '|');
        $total += abs($b[2] - $b[0]) - $barW + $spacing;
    }
    return $total - $spacing;
}

/* text with optional letter spacing; $align: left | center */
function put($im, $font, $size, $x, $y, $color, $text, $spacing = 0, $align = 'left')
{
    if ($align === 'center') $x = $x - tw($font, $size, $text, $spacing) / 2;
    if ($spacing == 0) {
        imagettftext($im, $size, 0, (int)$x, (int)$y, $color, $font, $text);
        return;
    }
    $len = mb_strlen($text);
    for ($i = 0; $i < $len; $i++) {
        $ch = mb_substr($text, $i, 1);
        imagettftext($im, $size, 0, (int)$x, (int)$y, $color, $font, $ch);
        $b = imagettfbbox($size, 0, $font, $ch . '|');
        $bp = imagettfbbox($size, 0, $font, '|');
        $x += abs($b[2] - $b[0]) - abs($bp[2] - $bp[0]) + $spacing;
    }
}

function wrap_text($font, $size, $text, $maxW)
{
    $lines = [];
    foreach (preg_split('/\R/u', $text) as $par) {
        if (trim($par) === '') { $lines[] = ''; continue; }
        $line = '';
        foreach (preg_split('/\s+/u', trim($par)) as $w) {
            while (tw($font, $size, $w) > $maxW && mb_strlen($w) > 1) {
                $cut = mb_strlen($w);
                while ($cut > 1 && tw($font, $size, mb_substr($w, 0, $cut)) > $maxW) $cut--;
                if ($line !== '') { $lines[] = $line; $line = ''; }
                $lines[] = mb_substr($w, 0, $cut);
                $w = mb_substr($w, $cut);
            }
            $test = $line === '' ? $w : $line . ' ' . $w;
            if ($line !== '' && tw($font, $size, $test) > $maxW) { $lines[] = $line; $line = $w; }
            else $line = $test;
        }
        if ($line !== '') $lines[] = $line;
    }
    return $lines;
}

function rounded_rect_fill($im, $x1, $y1, $x2, $y2, $r, $color)
{
    imagefilledrectangle($im, $x1 + $r, $y1, $x2 - $r, $y2, $color);
    imagefilledrectangle($im, $x1, $y1 + $r, $x2, $y2 - $r, $color);
    imagefilledellipse($im, $x1 + $r, $y1 + $r, $r * 2, $r * 2, $color);
    imagefilledellipse($im, $x2 - $r, $y1 + $r, $r * 2, $r * 2, $color);
    imagefilledellipse($im, $x1 + $r, $y2 - $r, $r * 2, $r * 2, $color);
    imagefilledellipse($im, $x2 - $r, $y2 - $r, $r * 2, $r * 2, $color);
}

function rounded_rect_line($im, $x1, $y1, $x2, $y2, $r, $color, $thick)
{
    imagesetthickness($im, $thick);
    imageline($im, $x1 + $r, $y1, $x2 - $r, $y1, $color);
    imageline($im, $x1 + $r, $y2, $x2 - $r, $y2, $color);
    imageline($im, $x1, $y1 + $r, $x1, $y2 - $r, $color);
    imageline($im, $x2, $y1 + $r, $x2, $y2 - $r, $color);
    imagearc($im, $x1 + $r, $y1 + $r, $r * 2, $r * 2, 180, 270, $color);
    imagearc($im, $x2 - $r, $y1 + $r, $r * 2, $r * 2, 270, 360, $color);
    imagearc($im, $x1 + $r, $y2 - $r, $r * 2, $r * 2, 90, 180, $color);
    imagearc($im, $x2 - $r, $y2 - $r, $r * 2, $r * 2, 0, 90, $color);
    imagesetthickness($im, 1);
}

/* ---------- measure everything first so the card is exactly as tall as it needs to be ---------- */
$W = 1080; $P = 72; $CW = $W - $P * 2; $PH = 360;

$tSize = 46; $TITLE = 'SWAPPED VALLEY JOURNAL'; $titleSpacing = 3;
while (tw($FONT_BOLD, $tSize, $TITLE, $titleSpacing) > $CW && $tSize > 20) $tSize -= 2;

$titleY = $P + $tSize + 6;
$dateY = $titleY + 52;
$rowY = $dateY + 46;
$tx = $P + $PH + 44;
$textW = $W - $P - $tx;

$nameSize = 56;
while (tw($FONT_BOLD, $nameSize, $c['name']) > $textW && $nameSize > 26) $nameSize -= 3;
$nameY = $rowY + $nameSize + 8;
$tagY = $nameY + 48;
$persSize = 21;
$persLines = wrap_text($FONT_MED, $persSize, j_personality($J), $textW);
$persY = $tagY + 52;
$pillH = 70;
$pillY = $persY + count($persLines) * 40 + 8;
$rowH = max($PH, $pillY + $pillH - $rowY);

$labels = ['PERSONAL REFLECTION', 'LESSONS LEARNED', 'IF IT WERE ME…'];
$bodySize = 23; $bodyLH = 48;
$secs = [];
foreach ($J['d'] as $i => $t) {
    if (trim($t) !== '') $secs[] = ['label' => $labels[$i], 'lines' => wrap_text($FONT_MED, $bodySize, trim($t), $CW)];
}
$y = $rowY + $rowH + 60;
$secY = [];
foreach ($secs as $s) { $secY[] = $y; $y += 44 + count($s['lines']) * $bodyLH + 36; }
$footY = $y + 10;
$H = max(1080, $footY + 70 + $P);

/* ---------- canvas ---------- */
$im = imagecreatetruecolor($W, $H);
imagealphablending($im, true);
imagesavealpha($im, true);

// background gradient (#1d5a2d -> #0d2a1a -> #050806)
$stops = [[0, [0x1d, 0x5a, 0x2d]], [0.4, [0x0d, 0x2a, 0x1a]], [1, [0x05, 0x08, 0x06]]];
for ($yy = 0; $yy < $H; $yy++) {
    $t = $yy / $H;
    for ($k = 0; $k < 2; $k++) {
        if ($t <= $stops[$k + 1][0]) {
            $f = ($t - $stops[$k][0]) / ($stops[$k + 1][0] - $stops[$k][0]);
            $r = (int)($stops[$k][1][0] + ($stops[$k + 1][1][0] - $stops[$k][1][0]) * $f);
            $g = (int)($stops[$k][1][1] + ($stops[$k + 1][1][1] - $stops[$k][1][1]) * $f);
            $b = (int)($stops[$k][1][2] + ($stops[$k + 1][1][2] - $stops[$k][1][2]) * $f);
            break;
        }
    }
    imageline($im, 0, $yy, $W, $yy, imagecolorallocate($im, $r, $g, $b));
}
// soft lime glow from the top (many very faint rings add up to a smooth glow)
for ($rad = 900; $rad > 20; $rad -= 20) {
    imagefilledellipse($im, $W / 2, 0, $rad * 2, $rad * 1.2, col($im, '#c6f432', 126));
}

// decorative leaves
for ($i = 0; $i < 18; $i++) {
    $cx = ($i * 197 + 60) % $W; $cy = ($i * 389 + 90) % $H; $s = 14 + ($i % 4) * 6; $ang = $i * 1.3;
    $pts = [];
    for ($a = 0; $a <= 20; $a++) { // upper curve then lower curve of a leaf shape
        $tt = $a / 20;
        $px = $tt * $s * 2; $py = -sin($tt * M_PI) * $s * 0.5;
        $pts[] = [$px, $py];
    }
    for ($a = 20; $a >= 0; $a--) {
        $tt = $a / 20;
        $px = $tt * $s * 2; $py = sin($tt * M_PI) * $s * 0.5;
        $pts[] = [$px, $py];
    }
    $flat = [];
    foreach ($pts as $p) {
        $flat[] = $cx + $p[0] * cos($ang) - $p[1] * sin($ang);
        $flat[] = $cy + $p[0] * sin($ang) + $p[1] * cos($ang);
    }
    imagefilledpolygon($im, $flat, count($flat) / 2, col($im, '#c6f432', 100));
}

// glowing lime border
for ($g = 14; $g >= 1; $g--) {
    rounded_rect_line($im, 18 - $g, 18 - $g, $W - 18 + $g, $H - 18 + $g, 44 + $g, col($im, '#c6f432', 126 - (int)(10 * (15 - $g) / 14)), 2);
}
rounded_rect_line($im, 18, 18, $W - 18, $H - 18, 44, col($im, '#c6f432'), 6);

// title (dark under-shadow, then lime)
put($im, $FONT_BOLD, $tSize, $W / 2, $titleY + 4, col($im, '#4b7a0a'), $TITLE, $titleSpacing, 'center');
put($im, $FONT_BOLD, $tSize, $W / 2, $titleY, col($im, '#c6f432'), $TITLE, $titleSpacing, 'center');
put($im, $FONT_MED, 21, $W / 2, $dateY, col($im, '#b9c9bd'), $J['date'], 0, 'center');

// photo: whole picture shown (contain), soft blurred copy fills the frame
$photoPath = root_path('images/' . $J['char'] . '.jpg');
$box = imagecreatetruecolor($PH, $PH);
imagefill($box, 0, 0, imagecolorallocate($box, 5, 8, 6));
$src = is_file($photoPath) ? @imagecreatefromjpeg($photoPath) : false;
if ($src) {
    $iw = imagesx($src); $ih = imagesy($src);
    // blurred cover (blur a small copy, then stretch it up)
    $sc = max($PH / $iw, $PH / $ih);
    $small = imagecreatetruecolor((int)($iw * $sc / 6) + 1, (int)($ih * $sc / 6) + 1);
    imagecopyresampled($small, $src, 0, 0, 0, 0, imagesx($small), imagesy($small), $iw, $ih);
    for ($b = 0; $b < 4; $b++) imagefilter($small, IMG_FILTER_GAUSSIAN_BLUR);
    imagefilter($small, IMG_FILTER_BRIGHTNESS, -70);
    $cw = (int)($iw * $sc); $ch = (int)($ih * $sc);
    imagecopyresampled($box, $small, (int)(($PH - $cw) / 2), (int)(($PH - $ch) / 2), 0, 0, $cw, $ch, imagesx($small), imagesy($small));
    // sharp picture on top
    $sc2 = min($PH / $iw, $PH / $ih);
    $dw = (int)($iw * $sc2); $dh = (int)($ih * $sc2);
    imagecopyresampled($box, $src, (int)(($PH - $dw) / 2), (int)(($PH - $dh) / 2), 0, 0, $dw, $dh, $iw, $ih);
} else {
    // no picture file yet: green tile with the first letter
    for ($yy = 0; $yy < $PH; $yy++) {
        $f = $yy / $PH;
        imageline($box, 0, $yy, $PH, $yy, imagecolorallocate($box, (int)(20 + 16 * $f), (int)(58 + 34 * (1 - abs($f - .5) * 2)), (int)(36 + 12 * $f)));
    }
    $lc = imagecolorallocate($box, 198, 244, 50);
    $bb = imagettfbbox(150, 0, $FONT_BOLD, mb_substr($c['name'], 0, 1));
    imagettftext($box, 150, 0, (int)(($PH - ($bb[2] - $bb[0])) / 2), (int)($PH / 2 + 52), $lc, $FONT_BOLD, mb_substr($c['name'], 0, 1));
}
// round the corners (28px)
$R = 28;
imagealphablending($box, false);
$clear = imagecolorallocatealpha($box, 0, 0, 0, 127);
for ($xx = 0; $xx < $R; $xx++) {
    for ($yy = 0; $yy < $R; $yy++) {
        if (($xx - $R) ** 2 + ($yy - $R) ** 2 > $R * $R) {
            imagesetpixel($box, $xx, $yy, $clear);
            imagesetpixel($box, $PH - 1 - $xx, $yy, $clear);
            imagesetpixel($box, $xx, $PH - 1 - $yy, $clear);
            imagesetpixel($box, $PH - 1 - $xx, $PH - 1 - $yy, $clear);
        }
    }
}
imagealphablending($box, true);
imagecopy($im, $box, $P, $rowY, 0, 0, $PH, $PH);
rounded_rect_line($im, $P, $rowY, $P + $PH - 1, $rowY + $PH - 1, 28, col($im, '#c6f432'), 5);

// name, tag, personality result
put($im, $FONT_BOLD, $nameSize, $tx, $nameY, col($im, '#ffffff'), $c['name']);
put($im, $FONT_BOLD, 22, $tx, $tagY, col($im, '#c6f432'), $c['tag']);
foreach ($persLines as $i => $l) put($im, $FONT_MED, $persSize, $tx, $persY + $i * 40, col($im, '#b9c9bd'), $l);

// mood pill with the emoji picture
$emojiFile = root_path('images/emoji/' . $J['mood'] . '.png');
$moodSize = 24;
$pillW = tw($FONT_BOLD, $moodSize, $m['l']) + 60 + 56;
rounded_rect_fill($im, $tx, $pillY, $tx + $pillW, $pillY + $pillH, 35, col($im, '#29481e'));
rounded_rect_line($im, $tx, $pillY, $tx + $pillW, $pillY + $pillH, 35, col($im, '#c6f432'), 3);
if (is_file($emojiFile) && ($em = @imagecreatefrompng($emojiFile))) {
    $ew = imagesx($em); $eh = imagesy($em); $es = 44;
    imagecopyresampled($im, $em, $tx + 26, $pillY + (int)(($pillH - $es) / 2), 0, 0, $es, $es, $ew, $eh);
}
put($im, $FONT_BOLD, $moodSize, $tx + 26 + 56, $pillY + 46, col($im, '#ffffff'), $m['l']);

// reflections
foreach ($secs as $i => $s) {
    put($im, $FONT_BOLD, 17, $P, $secY[$i], col($im, '#c6f432'), $s['label'], 4);
    foreach ($s['lines'] as $j => $l) put($im, $FONT_MED, $bodySize, $P, $secY[$i] + 46 + $j * $bodyLH, col($im, '#eaf5e6'), $l);
}

// footer
imagesetthickness($im, 2);
imageline($im, $P, $footY, $W - $P, $footY, col($im, '#c6f432', 90));
imagesetthickness($im, 1);
put($im, $FONT_MED, 15, $W / 2, $footY + 48, col($im, '#8aa08f'), 'SWAPPED • A SKYDANCE ANIMATION FILM • ONLY ON NETFLIX', 3, 'center');

/* ---------- send as a download ---------- */
$name = 'swapped-journal-' . $J['char'] . '-' . date('Y-m-d') . '.png';
header('Content-Type: image/png');
header('Content-Disposition: attachment; filename="' . $name . '"');
header('Cache-Control: no-store');
imagepng($im);
imagedestroy($im);
