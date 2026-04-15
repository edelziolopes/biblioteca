<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/header.php';

$pdo = pdo();
$totalLivros = $pdo->query("SELECT COUNT(*) FROM livros")->fetchColumn();
$totalAlunos = $pdo->query("SELECT COUNT(*) FROM alunos WHERE email_verificado = 1")->fetchColumn();
$totalEmprestimos = $pdo->query("SELECT COUNT(*) FROM emprestimos WHERE status = 'ativo'")->fetchColumn();
$totalSugestoes = $pdo->query("SELECT COUNT(*) FROM sugestoes WHERE status = 'pendente'")->fetchColumn();
$totalAvaliacoes = $pdo->query("SELECT COUNT(*) FROM avaliacoes")->fetchColumn();

// Ultimos emprestimos
$ultimosEmp = $pdo->query("SELECT e.*, a.nome_completo, l.titulo FROM emprestimos e JOIN alunos a ON e.aluno_id = a.id JOIN livros l ON e.livro_id = l.id ORDER BY e.data_emprestimo DESC LIMIT 5")->fetchAll();
?>

<div class="stats">
    <div class="stat-card">
        <div class="stat-icon">&#128214;</div>
        <div class="stat-value"><?= $totalLivros ?></div>
        <div class="stat-label">Livros</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">&#127891;</div>
        <div class="stat-value"><?= $totalAlunos ?></div>
        <div class="stat-label">Alunos</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">&#128230;</div>
        <div class="stat-value"><?= $totalEmprestimos ?></div>
        <div class="stat-label">Emprestimos Ativos</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">&#128221;</div>
        <div class="stat-value"><?= $totalSugestoes ?></div>
        <div class="stat-label">Sugestoes Pendentes</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-top:1.5rem">
    <div class="table-wrapper" style="grid-column:1/-1">
        <h3 style="padding:1rem 1rem 0">Ultimos Emprestimos</h3>
        <table>
            <thead><tr><th>Aluno</th><th>Livro</th><th>Data</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($ultimosEmp as $row): ?>
                    <tr>
                        <td><?= escape($row['nome_completo']) ?></td>
                        <td><?= escape($row['titulo']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($row['data_emprestimo'])) ?></td>
                        <td>
                            <?php if ($row['status'] === 'ativo'): ?>
                                <span class="badge badge-warning">Ativo</span>
                            <?php elseif ($row['status'] === 'devolvido'): ?>
                                <span class="badge badge-success">Devolvido</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Atrasado</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>