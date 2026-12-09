<?php

date_default_timezone_set('Asia/Manila');
session_start();

require __DIR__ . '/includes/data.php';
require __DIR__ . '/includes/helpers.php';
require __DIR__ . '/includes/journal.php';

$page = $_GET['page'] ?? 'home';
if (!is_string($page) || !isset($TITLES[$page])) {
    $page = 'home';
}

// Journal forms are handled before any HTML is sent
if ($page === 'journal' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    j_handle_post();
}

$jstep = 1;
$jview = 'quiz';
if ($page === 'journal') {
    list($jstep, $jview) = j_guard_get();
}

$overlay = '';   // popups (character modals, gallery lightbox) that pages can add

include __DIR__ . '/includes/header.php';
include __DIR__ . '/pages/' . $page . '.php';
include __DIR__ . '/includes/footer.php';
