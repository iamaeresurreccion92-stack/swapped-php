<?php
/* Small helper functions used by every page */

function e($s)
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function root_path($rel)
{
    return dirname(__DIR__) . '/' . $rel;
}

function has_img($src)
{
    return is_file(root_path($src));
}

/* Shows the picture, or the green "Add images/xxx.jpg" placeholder when the file is missing. */
function img_or_ph($src, $alt, $label, $showSmall = true)
{
    if (has_img($src)) {
        return '<img src="' . e($src) . '" alt="' . e($alt) . '">';
    }
    return '<div class="ph"><div>' . e($label) . ($showSmall ? '<small>Add ' . e($src) . '</small>' : '') . '</div></div>';
}

function page_url($page, $params = [])
{
    $q = array_merge(['page' => $page], $params);
    return 'index.php?' . http_build_query($q);
}

/* Falling leaves: random position/speed are picked by PHP every time the page loads */
function leaves($count = 18)
{
    $out = '<div class="leaves" aria-hidden="true">';
    for ($i = 0; $i < $count; $i++) {
        $left  = round(mt_rand(0, 10000) / 100, 2);
        $dur   = round(8 + mt_rand(0, 1000) / 100, 2);
        $delay = round(-mt_rand(0, 1400) / 100, 2);
        $scale = round(0.5 + mt_rand(0, 100) / 100, 2);
        $out .= '<span style="left:' . $left . '%;animation-duration:' . $dur . 's;animation-delay:' . $delay . 's;transform:scale(' . $scale . ')"></span>';
    }
    return $out . '</div>';
}
