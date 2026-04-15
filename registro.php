<?php
$pageTitle = 'Cadastro - Biblioteca Escola Industrial';
require_once __DIR__ . '/includes/header.php';

if (isLoggedIn()) redirect('/');

$erro = '';
$sucesso = false;
$emailEnviado = false;
$emailLog = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $senha2 = $_POST['senha2'] ?? '';
    $turmaId = (int)($_POST['turma_id'] ?? 0);
    $ra = trim($_POST['ra'] ?? '');

    $pdo = getDB();

    if (!$nome || !$email || !$senha || !$turmaId) {
        $erro = 'Preencha todos os campos obrigatorios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'E-mail invalido.';
    } elseif ($senha !== $senha2) {
        $erro = 'As senhas nao conferem.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha deve ter pelo menos 6 caracteres.';
    } else {
        $existing = $pdo->prepare("SELECT id FROM alunos WHERE email = ?");
        $existing->execute([$email]);
        if ($existing->fetch()) {
            $erro = 'Este e-mail ja esta cadastrado.';
        } else {
            $token = gerarToken();
            $hash = password_hash($senha, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO alunos (nome_completo, email, senha, turma_id, ra, token_verificacao) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$nome, $email, $hash, $turmaId, $ra, $token])) {
                $enviado = enviarEmailVerificacao($email, $nome, $token);
                if ($enviado) {
                    $emailEnviado = true;
                    flashMessage('success', 'Cadastro realizado! Verifique seu e-mail para ativar a conta.');
                    redirect('/login.php');
                } else {
                    $emailLog = $email;
                    $sucesso = true;
                }
            }
        }
    }
}

$turmas = getDB()->query("SELECT * FROM turmas ORDER BY nome")->fetchAll();
?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-logo">
            <div class="icon">&#128218;</div>
            <h2>Criar Conta</h2>
            <p class="auth-sub">Preencha seus dados para acessar a biblioteca</p>
        </div>

        <?php if ($erro): ?>
            <div class="flash flash-danger"><?= escape($erro) ?></div>
        <?php endif; ?>

        <?php if ($sucesso): ?>
            <div class="flash flash-warning">
                Seu cadastro foi realizado! O e-mail de verificacao foi salvo no sistema.
                <?php if ($emailLog): ?>
                    <br><br><strong>Para teste, verifique manualmente:</strong><br>
                    <a href="/verificar.php?demo=<?= urlencode($emailLog) ?>" style="color:var(--primary)">Clique aqui para verificar seu e-mail</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Nome Completo *</label>
                <input type="text" name="nome" required value="<?= escape($_POST['nome'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>E-mail *</label>
                <input type="email" name="email" required value="<?= escape($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>RA (Registro Academico)</label>
                <input type="text" name="ra" value="<?= escape($_POST['ra'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Turma *</label>
                <select name="turma_id" required>
                    <option value="">Selecione sua turma</option>
                    <?php foreach ($turmas as $t): ?>
                        <option value="<?= $t['id'] ?>" <?= (($_POST['turma_id'] ?? '') == $t['id']) ? 'selected' : '' ?>><?= escape($t['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Senha *</label>
                <input type="password" name="senha" required minlength="6">
            </div>
            <div class="form-group">
                <label>Confirmar Senha *</label>
                <input type="password" name="senha2" required minlength="6">
            </div>
            <button type="submit" class="btn btn-primary btn-block">Criar Minha Conta</button>
        </form>

        <div class="auth-links">
            Ja tem conta? <a href="/login.php">Fazer login</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>