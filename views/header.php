<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Lab9Web - PHP Modular') ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
<header class="site-header">
    <h1>PHP Modular</h1>
    <p>Praktikum 9: Modularisasi, Function, Template, dan Routing</p>
</header>
<nav class="nav">
    <a href="index.php?page=dashboard">Dashboard</a>
    <a href="index.php?page=home">Home</a>
    <a href="index.php?page=profil">Profil</a>
    <a href="index.php?page=kontak">Kontak</a>
    <a href="index.php?page=function">Demo Function</a>
    <a href="index.php?page=user/list">Data Barang</a>
    <a href="index.php?page=auth/login">Login Demo</a>
    <?php if (!empty($_SESSION['is_login'])): ?>
        <a href="index.php?page=auth/logout">Logout</a>
    <?php endif; ?>
</nav>
<main class="main">
<?php if ($flash = getFlash()): ?>
    <div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>
