<?php
$pageTitle = 'Login - Biblioteca Escola Industrial';
require_once __DIR__ . '/includes/header.php';

if (isLoggedIn()) redirect('/');

$erro = '';
$msg = '';

if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'login_required') $msg = 'Faca login para acessar esta pagina.';
    if ($_GET['msg'] === 'not_verified') $msg = 'Verifique seu e-mail antes de fazer login.';
    if ($_GET['msg'] === 'verified') $msg = 'E-mail verificado com sucesso! Faca login.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $pdo = getDB();

    $stmt = $pdo->prepare("SELECT * FROM alunos WHERE email = ?");
    $stmt->execute([$email]);
    $aluno = $stmt->fetch();

    if ($aluno && password_verify($senha, $aluno['senha'])) {
        if ($aluno['email_verificado']) {
            $_SESSION['aluno_id'] = $aluno['id'];
            $_SESSION['aluno_nome'] = $aluno['nome_completo'];
            $_SESSION['aluno_turma_id'] = $aluno['turma_id'];
            redirect('/');
        } else {
            $erro = 'Voce ainda nao verificou seu e-mail. Verifique sua caixa de entrada.';
        }
    } else {
        $erro = 'E-mail ou senha incorretos.';
    }
}
?>

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-logo">
            <div class="icon">&#128218;</div>
            <h2>Bem-vindo de volta!</h2>
            <p class="auth-sub">Faca login para acessar a biblioteca</p>
        </div>

        <?php if ($msg): ?>
            <div class="flash flash-info"><?= escape($msg) ?></div>
        <?php endif; ?>

        <?php if ($erro): ?>
            <div class="flash flash-danger"><?= escape($erro) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>E-mail</label>
                <input type="email" name="email" required value="<?= escape($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Senha</label>
                <input type="password" name="senha" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Entrar</button>
        </form>

        <div class="auth-links">
            Nao tem conta? <a href="/registro.php">Cadastre-se gratuitamente</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>