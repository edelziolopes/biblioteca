<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escape($pageTitle ?? SITE_NAME) ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="navbar-inner">
        <a href="/" class="navbar-brand">
            <div class="logo-icon">&#128218;</div>
            <span>Escola Industrial</span>
        </a>
        <button class="menu-toggle" onclick="toggleMenu()">&#9776;</button>
        <ul class="nav-links" id="navLinks">
            <li><a href="/">Inicio</a></li>
            <li><a href="/catalogo.php">Catalogo</a></li>
            <?php if (isLoggedIn()): ?>
                <li><a href="/meus-emprestimos.php">Meus Emprestimos</a></li>
                <li><a href="/sugestoes.php">Sugestoes</a></li>
                <li><a href="/perfil.php">Perfil</a></li>
            <?php endif; ?>
        </ul>
        <div class="nav-user">
            <?php if (isLoggedIn()): ?>
                <span class="nav-user-name"><?= escape($_SESSION['aluno_nome']) ?></span>
                <a href="/logout.php" class="btn-nav">Sair</a>
            <?php else: ?>
                <a href="/login.php" class="btn-nav">Entrar</a>
                <a href="/registro.php" class="btn-nav" style="background:rgba(255,255,255,.3)">Cadastrar</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main>
<?php flashMessage('show'); ?>
<script>
function toggleMenu() {
    document.getElementById('navLinks').classList.toggle('open');
}
</script>