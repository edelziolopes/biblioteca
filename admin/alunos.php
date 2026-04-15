<?php
$pageTitle = 'Gerenciar Alunos';
require_once __DIR__ . '/header.php';

$pdo = pdo();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['salvar'])) {
        $nome = trim($_POST['nome_completo']);
        $email = trim($_POST['email']);
        $turmaId = (int)$_POST['turma_id'];
        $ra = trim($_POST['ra'] ?? '');

        if (isset($_POST['edit_id']) && $_POST['edit_id']) {
            $editId = (int)$_POST['edit_id'];
            $pdo->prepare("UPDATE alunos SET nome_completo = ?, email = ?, turma_id = ?, ra = ? WHERE id = ?")
                ->execute([$nome, $email, $turmaId, $ra, $editId]);
            flashMessage('success', 'Aluno atualizado!');
        } else {
            $senha = trim($_POST['senha'] ?? '123456');
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $pdo->prepare("INSERT INTO alunos (nome_completo, email, senha, turma_id, ra, email_verificado) VALUES (?, ?, ?, ?, ?, 1)")
                ->execute([$nome, $email, $hash, $turmaId, $ra]);
            flashMessage('success', 'Aluno cadastrado com sucesso!');
        }
        header('Location: /admin/alunos.php'); exit;
    }
    if (isset($_POST['excluir'])) {
        $pdo->prepare("DELETE FROM alunos WHERE id = ?")->execute([(int)$_POST['id']]);
        flashMessage('success', 'Aluno excluido!');
        header('Location: /admin/alunos.php'); exit;
    }
    if (isset($_POST['verificar'])) {
        $pdo->prepare("UPDATE alunos SET email_verificado = 1 WHERE id = ?")->execute([(int)$_POST['id']]);
        flashMessage('success', 'Aluno verificado!');
        header('Location: /admin/alunos.php'); exit;
    }
}

$alunos = $pdo->query("SELECT a.*, t.nome as turma_nome FROM alunos a JOIN turmas t ON a.turma_id = t.id ORDER BY a.nome_completo")->fetchAll();
$turmas = $pdo->query("SELECT * FROM turmas ORDER BY nome")->fetchAll();
$editAluno = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM alunos WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editAluno = $stmt->fetch();
}
?>

<?php if ($editAluno): ?>
<div class="form-card" style="max-width:100%;margin:0 0 2rem 0">
    <h2>Editar Aluno</h2>
    <form method="POST">
        <input type="hidden" name="edit_id" value="<?= $editAluno['id'] ?>">
        <div class="form-group"><label>Nome Completo *</label><input type="text" name="nome_completo" value="<?= escape($editAluno['nome_completo']) ?>" required></div>
        <div class="form-group"><label>Email *</label><input type="email" name="email" value="<?= escape($editAluno['email']) ?>" required></div>
        <div class="form-group"><label>RA</label><input type="text" name="ra" value="<?= escape($editAluno['ra'] ?? '') ?>"></div>
        <div class="form-group"><label>Turma *</label>
            <select name="turma_id" required>
                <?php foreach ($turmas as $t): ?>
                    <option value="<?= $t['id'] ?>" <?= $t['id'] == $editAluno['turma_id'] ? 'selected' : '' ?>><?= escape($t['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="btn-group"><button type="submit" name="salvar" class="btn btn-primary">Salvar</button><a href="/admin/alunos.php" class="btn btn-outline">Cancelar</a></div>
    </form>
</div>
<?php endif; ?>

<div class="form-card" style="max-width:100%;margin:0 0 2rem 0">
    <h2>Cadastrar Aluno</h2>
    <form method="POST">
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem">
            <div class="form-group"><label>Nome Completo *</label><input type="text" name="nome_completo" required></div>
            <div class="form-group"><label>Email *</label><input type="email" name="email" required></div>
            <div class="form-group"><label>RA</label><input type="text" name="ra"></div>
        </div>
        <div class="form-group"><label>Senha (padrao: 123456)</label><input type="password" name="senha" value="123456"></div>
        <div class="form-group"><label>Turma *</label>
            <select name="turma_id" required>
                <option value="">Selecione</option>
                <?php foreach ($turmas as $t): ?><option value="<?= $t['id'] ?>"><?= escape($t['nome']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <button type="submit" name="salvar" class="btn btn-primary">Cadastrar</button>
    </form>
</div>

<div class="table-wrapper">
    <table>
        <thead><tr><th>Nome</th><th>Email</th><th>RA</th><th>Turma</th><th>Verificado</th><th>Acoes</th></tr></thead>
        <tbody>
            <?php foreach ($alunos as $a): ?>
                <tr>
                    <td><strong><?= escape($a['nome_completo']) ?></strong></td>
                    <td><?= escape($a['email']) ?></td>
                    <td><?= escape($a['ra'] ?? '-') ?></td>
                    <td><?= escape($a['turma_nome']) ?></td>
                    <td>
                        <?php if ($a['email_verificado']): ?>
                            <span class="badge badge-success">Sim</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Nao</span>
                            <form method="POST" style="display:inline"><input type="hidden" name="id" value="<?= $a['id'] ?>"><button type="submit" name="verificar" class="btn btn-success btn-sm" style="margin-left:.25rem">Verificar</button></form>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="btn-group">
                            <a href="/admin/alunos.php?edit=<?= $a['id'] ?>" class="btn btn-outline btn-sm">Editar</a>
                            <form method="POST" onsubmit="return confirmDelete()"><input type="hidden" name="id" value="<?= $a['id'] ?>"><button type="submit" name="excluir" class="btn btn-danger btn-sm">Excluir</button></form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>