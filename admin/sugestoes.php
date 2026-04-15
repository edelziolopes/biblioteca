<?php
$pageTitle = 'Gerenciar Sugestoes';
require_once __DIR__ . '/header.php';

$pdo = pdo();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['status'])) {
        $id = (int)$_POST['id'];
        $status = $_POST['status'];
        $pdo->prepare("UPDATE sugestoes SET status = ? WHERE id = ?")->execute([$status, $id]);
        flashMessage('success', "Sugestao marcada como {$status}!");

        // Se aprovada, cadastrar automaticamente como livro
        if ($status === 'aprovada') {
            $sug = $pdo->prepare("SELECT * FROM sugestoes WHERE id = ?");
            $sug->execute([$id]);
            $s = $sug->fetch();
            if ($s) {
                // Verificar se ja existe
                $exist = $pdo->prepare("SELECT id FROM livros WHERE titulo = ?");
                $exist->execute([$s['titulo_sugerido']]);
                if (!$exist->fetch()) {
                    $pdo->prepare("INSERT INTO livros (titulo, autor, genero_id) SELECT ?, ?, 1 WHERE NOT EXISTS (SELECT 1 FROM livros WHERE titulo = ?)")
                        ->execute([$s['titulo_sugerido'], $s['autor_sugerido'] ?? '', $s['titulo_sugerido']]);
                }
            }
        }
        header('Location: /admin/sugestoes.php'); exit;
    }
}

$sugestoes = $pdo->query("SELECT s.*, a.nome_completo FROM sugestoes s JOIN alunos a ON s.aluno_id = a.id ORDER BY CASE s.status WHEN 'pendente' THEN 0 WHEN 'aprovada' THEN 1 ELSE 2 END, s.criado_em DESC")->fetchAll();
?>

<div class="table-wrapper">
    <table>
        <thead><tr><th>Aluno</th><th>Titulo Sugerido</th><th>Autor</th><th>Justificativa</th><th>Data</th><th>Status</th><th>Acao</th></tr></thead>
        <tbody>
            <?php foreach ($sugestoes as $s): ?>
                <tr>
                    <td><?= escape($s['nome_completo']) ?></td>
                    <td><strong><?= escape($s['titulo_sugerido']) ?></strong></td>
                    <td><?= escape($s['autor_sugerido'] ?? '-') ?></td>
                    <td><?= $s['justificativa'] ? escape(substr($s['justificativa'], 0, 80)) . (strlen($s['justificativa']) > 80 ? '...' : '') : '-' ?></td>
                    <td><?= date('d/m/Y', strtotime($s['criado_em'])) ?></td>
                    <td>
                        <?php if ($s['status'] === 'pendente'): ?>
                            <span class="badge badge-warning">Pendente</span>
                        <?php elseif ($s['status'] === 'aprovada'): ?>
                            <span class="badge badge-success">Aprovada</span>
                        <?php else: ?>
                            <span class="badge badge-danger">Recusada</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($s['status'] === 'pendente'): ?>
                            <div class="btn-group">
                                <form method="POST">
                                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                    <input type="hidden" name="status" value="aprovada">
                                    <button type="submit" class="btn btn-success btn-sm">Aprovar</button>
                                </form>
                                <form method="POST">
                                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                                    <input type="hidden" name="status" value="recusada">
                                    <button type="submit" class="btn btn-danger btn-sm">Recusar</button>
                                </form>
                            </div>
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