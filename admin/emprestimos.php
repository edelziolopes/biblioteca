<?php
$pageTitle = 'Gerenciar Emprestimos';
require_once __DIR__ . '/header.php';

$pdo = pdo();

// Devolver
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['devolver'])) {
    $empId = (int)$_POST['id'];
    $livroId = (int)$_POST['livro_id'];
    $pdo->prepare("UPDATE emprestimos SET status = 'devolvido', data_devolucao = CURRENT_TIMESTAMP WHERE id = ? AND status IN ('ativo','atrasado')")
        ->execute([$empId]);
    $pdo->prepare("UPDATE livros SET exemplares_disponiveis = exemplares_disponiveis + 1 WHERE id = ?")->execute([$livroId]);
    flashMessage('success', 'Devolucao registrada!');
    header('Location: /admin/emprestimos.php'); exit;
}

// Registrar atraso automatico
$pdo->exec("UPDATE emprestimos SET status = 'atrasado' WHERE status = 'ativo' AND data_limite < datetime('now')");

$filtro = $_GET['filtro'] ?? 'todos';
$sql = "SELECT e.*, a.nome_completo, l.titulo, l.autor FROM emprestimos e JOIN alunos a ON e.aluno_id = a.id JOIN livros l ON e.livro_id = l.id WHERE 1";
if ($filtro === 'ativo') $sql .= " AND e.status = 'ativo'";
elseif ($filtro === 'atrasado') $sql .= " AND e.status = 'atrasado'";
elseif ($filtro === 'devolvido') $sql .= " AND e.status = 'devolvido'";
$sql .= " ORDER BY e.data_emprestimo DESC";
$emprestimos = $pdo->query($sql)->fetchAll();
?>

<div style="margin-bottom:1rem" class="btn-group">
    <a href="/admin/emprestimos.php" class="btn <?= $filtro === 'todos' ? 'btn-primary' : 'btn-outline' ?> btn-sm">Todos</a>
    <a href="/admin/emprestimos.php?filtro=ativo" class="btn <?= $filtro === 'ativo' ? 'btn-primary' : 'btn-outline' ?> btn-sm">Ativos</a>
    <a href="/admin/emprestimos.php?filtro=atrasado" class="btn <?= $filtro === 'atrasado' ? 'btn-primary' : 'btn-outline' ?> btn-sm">Atrasados</a>
    <a href="/admin/emprestimos.php?filtro=devolvido" class="btn <?= $filtro === 'devolvido' ? 'btn-primary' : 'btn-outline' ?> btn-sm">Devolvidos</a>
</div>

<div class="table-wrapper">
    <table>
        <thead><tr><th>Aluno</th><th>Livro</th><th>Autor</th><th>Emprestimo</th><th>Limite</th><th>Devolucao</th><th>Status</th><th>Acao</th></tr></thead>
        <tbody>
            <?php foreach ($emprestimos as $row): ?>
                <tr>
                    <td><?= escape($row['nome_completo']) ?></td>
                    <td><a href="/livro.php?id=<?= $row['livro_id'] ?>" style="color:var(--primary);text-decoration:none"><?= escape($row['titulo']) ?></a></td>
                    <td><?= escape($row['autor']) ?></td>
                    <td><?= date('d/m/Y', strtotime($row['data_emprestimo'])) ?></td>
                    <td><?= date('d/m/Y', strtotime($row['data_limite'])) ?></td>
                    <td><?= $row['data_devolucao'] ? date('d/m/Y', strtotime($row['data_devolucao'])) : '-' ?></td>
                    <td>
                        <?php if ($row['status'] === 'devolvido'): ?>
                            <span class="badge badge-success">Devolvido</span>
                        <?php elseif ($row['status'] === 'atrasado'): ?>
                            <span class="badge badge-danger">Atrasado</span>
                        <?php else: ?>
                            <span class="badge badge-warning">Ativo</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($row['status'] !== 'devolvido'): ?>
                            <form method="POST">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <input type="hidden" name="livro_id" value="<?= $row['livro_id'] ?>">
                                <button type="submit" name="devolver" class="btn btn-success btn-sm">Devolver</button>
                            </form>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>