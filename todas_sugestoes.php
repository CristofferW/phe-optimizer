<?php
require_once __DIR__ . '/controller/session.php';
require_once __DIR__ . '/model/Database.php';
exigirLogin();

$pdo = Database::conectar();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['resposta_id'])) {
    $stmt = $pdo->prepare("UPDATE sugestoes SET resposta = ? WHERE id = ?");
    $stmt->execute([$_POST['resposta_texto'], $_POST['resposta_id']]);
    header('Location: todas_sugestoes.php');
    exit;
}

$sugestoes = $pdo->query("SELECT s.*, u.email FROM sugestoes s JOIN usuarios u ON s.usuario_id = u.id ORDER BY curtidas DESC, id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Todas as Sugestões</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
textarea { resize: vertical; }
</style>
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
<div class="container">
<a href="admin.php" class="btn btn-outline-light btn-sm">⬅ Voltar</a>
<span class="navbar-brand">Todas as Sugestões</span>
</div>
</nav>

<div class="container mt-4">
<h4>Lista Completa de Sugestões</h4>

<?php foreach ($sugestoes as $s): ?>
<div class="card mb-2" id="sugestao-<?= $s['id'] ?>">
  <div class="card-body">
    <p><strong>Email:</strong> <?= htmlspecialchars($s['email']) ?></p>
    <p><strong>Categoria:</strong> <?= htmlspecialchars($s['categoria']) ?></p>
    <p><?= nl2br(htmlspecialchars($s['texto'])) ?></p>
    <small>Curtidas: <?= (int)$s['curtidas'] ?></small><br>
    <?php if (!empty($s['resposta'])): ?>
    <div class="mt-2 text-success">Resposta: <?= nl2br(htmlspecialchars($s['resposta'])) ?></div>
    <?php endif; ?>

    <form method="post" class="mt-2">
      <input type="hidden" name="resposta_id" value="<?= $s['id'] ?>">
      <textarea name="resposta_texto" class="form-control" placeholder="Responder..."><?= htmlspecialchars($s['resposta'] ?? '') ?></textarea>
      <button class="btn btn-sm btn-success mt-1">Responder</button>
    </form>

    <form method="post" action="view/excluir_sugestao.php" class="mt-1" onsubmit="return confirm('Excluir esta sugestão?');">
      <input type="hidden" name="id" value="<?= $s['id'] ?>">
      <button class="btn btn-sm btn-danger">Excluir</button>
    </form>
  </div>
</div>
<?php endforeach; ?>

</div>
</body>
</html>
