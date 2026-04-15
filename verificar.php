<?php
$pageTitle = 'Verificar E-mail - Biblioteca Escola Industrial';
require_once __DIR__ . '/config.php';

$mensagem = '';
$tipo = 'info';

// Modo demo (quando email nao pode ser enviado)
if (isset($_GET['demo'])) {
    $pdo = getDB();
    $stmt = $pdo->prepare("UPDATE alunos SET email_verificado = 1, token_verificacao = NULL WHERE email = ? AND email_verificado = 0");
    if ($stmt->execute([$_GET['demo']])) {
        $mensagem = 'E-mail verificado com sucesso (modo demo)!';
        $tipo = 'success';
    }
} elseif (isset($_GET['token'])) {
    $pdo = getDB();
    $stmt = $pdo->prepare("UPDATE alunos SET email_verificado = 1, token_verificacao = NULL WHERE token_verificacao = ? AND email_verificado = 0");
    if ($stmt->execute([$_GET['token']]) && $stmt->rowCount() > 0) {
        $mensagem = 'E-mail verificado com sucesso!';
        $tipo = 'success';
    } else {
        $mensagem = 'Link de verificacao invalido ou expirado.';
        $tipo = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escape($pageTitle) ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<div class="auth-container">
    <div class="auth-card text-center">
        <div class="icon" style="width:64px;height:64px;background:linear-gradient(135deg,<?= $tipo === 'success' ? 'var(--success),#059669' : 'var(--danger),#dc2626' ?>);border-radius:16px;display:inline-flex;align-items:center;justify-content:center;font-size:2rem;margin-bottom:1rem">
            <?= $tipo === 'success' ? '&#10004;' : '&#10008;' ?>
        </div>
        <h2><?= $tipo === 'success' ? 'Verificado!' : 'Erro' ?></h2>
        <p class="auth-sub"><?= escape($mensagem) ?></p>
        <?php if ($tipo === 'success'): ?>
            <a href="/login.php?msg=verified" class="btn btn-primary mt-2">Ir para o Login</a>
        <?php else: ?>
            <a href="/login.php" class="btn btn-primary mt-2">Voltar ao Login</a>
        <?php endif; ?>
    </div>
</div>
</body>
</html>