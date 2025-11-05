<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$BASE = $_SESSION['BASE_URL'] ?? rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'])), '/');
if ($BASE === '.' || $BASE === '/') $BASE = '';

/** Ảnh hero */
$HERO = $BASE . '/public/uploads/about-hero.jpg';

/** (tuỳ chọn) nội dung động */
$ABOUT_TITLE = 'Giới thiệu về Nguyễn Dũng';

/** Gọi partial chứa HTML/CSS chính */
require __DIR__ . '/content.php';
