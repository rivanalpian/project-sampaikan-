<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul_halaman ?? 'SAMPAIKAN') ?> - SAMPAIKAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css?v=9">
</head>
<body class="<?= empty($pakai_sidebar) ? '' : 'app' ?>">
<?php
if (!empty($pakai_sidebar)) {
    require __DIR__ . '/sidebar-' . $user['role'] . '.php';
}
?>
