<?php
require_once __DIR__ . '/../config.php';
requireAdmin();
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - <?= escape($pageTitle ?? 'Painel') ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<aside class="admin-sidebar" id="sidebar">
    <div class="sidebar-brand">
        <h3>Escola Industrial</h3>
        <small>Painel Admin</small>
    </div>
    <nav>
        <a href="/admin/" class="<?= $currentPage === 'index' ? 'active' : '' ?>">
            <span class="nav-icon">&#128200;</span> Dashboard
        </a>
        <a href="/admin/livros.php" class="<?= $currentPage === 'livros' ? 'active' : '' ?>">
            <span class="nav-icon">&#128214;</span> Livros
        </a>
        <a href="/admin/alunos.php" class="<?= $currentPage === 'alunos' ? 'active' : '' ?>">
            <span class="nav-icon">&#127891;</span> Alunos
        </a>
        <a href="/admin/emprestimos.php" class="<?= $currentPage === 'emprestimos' ? 'active' : '' ?>">
            <span class="nav-icon">&#128230;</span> Emprestimos
        </a>
        <a href="/admin/avaliacoes.php" class="<?= $currentPage === 'avaliacoes' ? 'active' : '' ?>">
            <span class="nav-icon">&#11088;</span> Avaliacoes
        </a>
        <a href="/admin/sugestoes.php" class="<?= $currentPage === 'sugestoes' ? 'active' : '' ?>">
            <span class="nav-icon">&#128221;</span> Sugestoes
        </a>
        <a href="/admin/turmas_generos.php" class="<?= $currentPage === 'turmas_generos' ? 'active' : '' ?>">
            <span class="nav-icon">&#128220;</span> Turmas & Generos
        </a>
        <a href="/admin/logout.php" style="margin-top:1rem;color:rgba(255,255,255,.5)">
            <span class="nav-icon">&#128682;</span> Sair do Painel
        </a>
    </nav>
</aside>

<div class="admin-content">
    <div class="admin-topbar">
        <button class="menu-toggle" onclick="document.getElementById('sidebar').classList.toggle('open')" style="background:var(--primary);padding:.5rem .75rem;border-radius:var(--radius-sm)">&#9776;</button>
        <h2><?= escape($pageTitle ?? 'Painel') ?></h2>
        <span style="font-size:.9rem;color:var(--text-muted)">Olá, <?= escape($_SESSION['admin_nome']) ?></span>
    </div>
<?php flashMessage('show'); ?>