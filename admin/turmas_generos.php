<?php
$pageTitle = 'Turmas & Generos';
require_once __DIR__ . '/header.php';

$pdo = pdo();

// Salvar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['nova_turma'])) {
        $nome = trim($_POST['nome']);
        if ($nome) {
            $pdo->prepare("INSERT INTO turmas (nome) VALUES (?)")->execute([$nome]);
            flashMessage('success', 'Turma adicionada!');
        }
    }
    if (isset($_POST['novo_genero'])) {
        $nome = trim($_POST['genero_nome']);
        if ($nome) {
            $pdo->prepare("INSERT INTO generos (nome) VALUES (?)")->execute([$nome]);
            flashMessage('success', 'Genero adicionado!');
        }
    }
    if (isset($_POST['excluir_turma'])) {
        $id = (int)$_POST['id'];
        $count = $pdo->prepare("SELECT COUNT(*) FROM alunos WHERE turma_id = ?");
        $count->execute([$id]);
        if ($count->fetchColumn() > 0) {
            flashMessage('danger', 'Nao e possivel excluir turma com alunos vinculados.');
        } else {
            $pdo->prepare("DELETE FROM turmas WHERE id = ?")->execute([$id]);
            flashMessage('success', 'Turma excluida!');
        }
        header('Location: /admin/turmas_generos.php'); exit;
    }
    if (isset($_POST['excluir_genero'])) {
        $id = (int)$_POST['id'];
        $count = $pdo->prepare("SELECT COUNT(*) FROM livros WHERE genero_id = ?");
        $count->execute([$id]);
        if ($count->fetchColumn() > 0) {
            flashMessage('danger', 'Nao e possivel excluir genero com livros vinculados.');
        } else {
            $pdo->prepare("DELETE FROM generos WHERE id = ?")->execute([$id]);
            flashMessage('success', 'Genero excluido!');
        }
        header('Location: /admin/turmas_generos.php'); exit;
    }
}

$turmas = $pdo->query("SELECT t.*, (SELECT COUNT(*) FROM alunos a WHERE a.turma_id = t.id) as qtd_alunos FROM turmas t ORDER BY t.nome")->fetchAll();
$generos = $pdo->query("SELECT g.*, (SELECT COUNT(*) FROM livros l WHERE l.genero_id = g.id) as qtd_livros FROM generos g ORDER BY g.nome")->fetchAll();
?>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem">
    <!-- TURMAS -->
    <div>
        <h2 style="margin-bottom:1rem">Turmas</h2>
        <div class="form-card" style="max-width:100%;margin:0 0 1rem 0">
            <form method="POST" style="display:flex;gap:.5rem">
                <input type="text" name="nome" placeholder="Nome da turma" required style="flex:1;padding:.5rem .75rem;border:2px solid var(--border);border-radius:var(--radius-sm)">
                <button type="submit" name="nova_turma" class="btn btn-primary btn-sm">Adicionar</button>
            </form>
        </div>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Turma</th><th>Alunos</th><th>Acao</th></tr></thead>
                <tbody>
                    <?php foreach ($turmas as $t): ?>
                        <tr>
                            <td><?= escape($t['nome']) ?></td>
                            <td><?= $t['qtd_alunos'] ?></td>
                            <td>
                                <form method="POST" onsubmit="return confirmDelete()">
                                    <input type="hidden" name="id" value="<?= $t['id'] ?>">
                                    <button type="submit" name="excluir_turma" class="btn btn-danger btn-sm">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- GENEROS -->
    <div>
        <h2 style="margin-bottom:1rem">Generos</h2>
        <div class="form-card" style="max-width:100%;margin:0 0 1rem 0">
            <form method="POST" style="display:flex;gap:.5rem">
                <input type="text" name="genero_nome" placeholder="Nome do genero" required style="flex:1;padding:.5rem .75rem;border:2px solid var(--border);border-radius:var(--radius-sm)">
                <button type="submit" name="novo_genero" class="btn btn-primary btn-sm">Adicionar</button>
            </form>
        </div>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>Genero</th><th>Livros</th><th>Acao</th></tr></thead>
                <tbody>
                    <?php foreach ($generos as $g): ?>
                        <tr>
                            <td><?= escape($g['nome']) ?></td>
                            <td><?= $g['qtd_livros'] ?></td>
                            <td>
                                <form method="POST" onsubmit="return confirmDelete()">
                                    <input type="hidden" name="id" value="<?= $g['id'] ?>">
                                    <button type="submit" name="excluir_genero" class="btn btn-danger btn-sm">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>