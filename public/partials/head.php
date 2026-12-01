<?php
declare(strict_types=1);
require_once __DIR__ . '/../../config/timezone.php';

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/jiwasapa/public/index.php'));
$basePath  = (string) preg_replace('#/public$#', '', $scriptDir);
$appUrl    = ($basePath === '' || $basePath === '/') ? '' : rtrim($basePath, '/');
$pageTitle = $pageTitle ?? 'JiwaSapa — Ruang Aman Konseling & Pendampingan Psikologi';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= $appUrl ?>/assets/img/brand/logo.svg">
    <script>window.APP_URL = <?= json_encode($appUrl) ?>;</script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="<?= $appUrl ?>/assets/css/app.css?v=1.1">
    <link rel="stylesheet" href="<?= $appUrl ?>/assets/css/print.css?v=1.1">
    <script src="<?= $appUrl ?>/assets/js/core/api.js?v=1.1"></script>
    <script src="<?= $appUrl ?>/assets/js/core/auth.js?v=1.1"></script>
    <script defer src="<?= $appUrl ?>/assets/js/app.js?v=1.1"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col" x-data x-init="$store.auth.checkSession()">