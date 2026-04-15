<?php
$pageTitle = 'Meus Emprestimos - Biblioteca Escola Industrial';
require_once __DIR__ . '/includes/header.php';
requireLogin();

$pdo = getDB();
$alunoId = $_SESSION['aluno_id'];

// Processar devolucao
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['devolver'])) {
    $empId = (int)$_POST['emprestimo_id'];
    $livroId = (int)$_POST['livro_id'];

    $stmt = $pdo->prepare("SELECT * FROM emprestimos WHERE id = ? AND aluno_id = ? AND status = 'ativo'");
    $stmt->execute([$empId, $alunoId]);
    if ($stmt->fetch()) {
        $pdo->prepare("UPDATE emprestimos SET status = 'devolvido', data_devolucao = CURRENT_TIMESTAMP WHERE id = ?")
            ->execute([$empId]);
        $pdo->prepare("UPDATE livros SET exemplares_disponiveis = exemplares_disponiveis + 1 WHERE id = ?")
            ->execute([$livroId]);
        flashMessage('success', 'Livro devolvido com sucesso!');
        header("Location: /meus-emprestimos.php"); exit;
    }
}

$emprestimos = $pdo->prepare("SELECT e.*, l.titulo, l.autor, l.capa_imagem
    FROM emprestimos e
    JOIN livros l ON e.livro_id = l.id
    WHERE e.aluno_id = ?
    ORDER BY e.data_emprestimo DESC");
$emprestimos->execute([$alunoId]);
?>

<div class="page-header">
    <div>
        <h1>Meus Emprestimos</h1>
        <p>Gerencie seus livros emprestados</p>
    </div>
</div>

<?php
$ativos = 0;
foreach ($emprestimos->fetchAll() as $row) {
    // Reset pointer
}
$emprestimos->execute([$alunoId]);
$rows = $emprestimos->fetchAll();
?>

<?php if ($rows): ?>
<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Livro</th>
                <th>Autor</th>
                <th>Data Emprestimo</th>
                <th>Devolucao Ate</th>
                <th>Status</th>
                <th>Acao</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row): ?>
                <?php
                $status = $row['status'];
                $isAtrasado = ($status === 'ativo' && strtotime($row['data_limite']) < time());
                if ($isAtrasado && $status === 'ativo') {
                    $pdo->prepare("UPDATE emprestimos SET status = 'atrasado' WHERE id = ?")->execute([$row['id']]);
                    $status = 'atrasado';
                }
                ?>
                <tr>
                    <td>
                        <a href="/livro.php?id=<?= $row['livro_id'] ?>" style="color:var(--primary);text-decoration:none;font-weight:600">
                            <?= escape($row['titulo']) ?>
                        </a>
                    </td>
                    <td><?= escape($row['autor']) ?></td>
                    <td><?= date('d/m/Y', strtotime($row['data_emprestimo'])) ?></td>
                    <td><?= date('d/m/Y', strtotime($row['data_limite'])) ?></td>
                    <td>
                        <?php if ($status === 'devolvido'): ?>
                            <span class="badge badge-success">Devolvido</span>
                        <?php elseif ($status === 'atrasado'): ?>
                            <span class="badge badge-danger">Atrasado</span>
                        <?php else: ?>
                            <span class="badge badge-warning">Ativo</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($status !== 'devolvido'): ?>
                            <form method="POST" style="display:inline">
                                <input type="hidden" name="emprestimo_id" value="<?= $row['id'] ?>">
                                <input type="hidden" name="livro_id" value="<?= $row['livro_id'] ?>">
                                <button type="submit" name="devolver" class="btn btn-success btn-sm">Devolver</button>
                            </form>
                        <?php else: ?>
                            <span style="color:var(--text-muted);font-size:.85rem">Avalie o livro na pagina dele</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php else: ?>
<div class="empty-state">
    <div class="empty-icon">&#128230;</div>
    <h3>Nenhum emprestimo</h3>
    <p>Explore o catalogo e solicite seu primeiro emprestimo!</p>
    <a href="/catalogo.php" class="btn btn-primary mt-2">Ver Catalogo</a>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>