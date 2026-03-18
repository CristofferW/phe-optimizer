<?php
require_once '../controller/session.php';
require_once '../model/Database.php';
exigirLogin();
$pdo = Database::conectar();

if (isset($_GET['excluir'])) {
  $idExcluir = (int)$_GET['excluir'];
  $usuario = $_SESSION['usuario_id'];
  $pdo->prepare("DELETE FROM sugestoes_likes WHERE sugestao_id = ?")->execute([$idExcluir]);
  $pdo->prepare("DELETE FROM sugestoes WHERE id = ? AND usuario_id = ?")->execute([$idExcluir, $usuario]);
  header('Location: perfil.php'); exit;
}

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$usuario = $stmt->fetch();

$sugestoes = $pdo->prepare("SELECT * FROM sugestoes WHERE usuario_id = ? ORDER BY id DESC");
$sugestoes->execute([$_SESSION['usuario_id']]);
$sugestoes = $sugestoes->fetchAll();

/* MOSTRAR SÓ OS 5 MAIS RECENTES */
$runs = $pdo->prepare("
  SELECT * FROM user_script_runs
  WHERE user_id = ?
  ORDER BY created_at DESC, id DESC
  LIMIT 5
");
$runs->execute([$_SESSION['usuario_id']]);
$runs = $runs->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Perfil</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>.card{border-radius:10px}</style>
</head>
<body>
<?php include 'componentes/navbar.php'; ?>

<div class="container mt-5">
  <h3>Seu Perfil</h3>
  <p><strong>Nome:</strong> <?= htmlspecialchars($usuario['nome']) ?></p>
  <p><strong>E-mail:</strong> <?= htmlspecialchars($usuario['email']) ?></p>

  <?php if (($usuario['tipo'] ?? '') === 'admin'): ?>
    <a href="../admin.php" class="btn btn-outline-warning mb-3">Acessar Painel Admin</a>
  <?php endif; ?>

  <h5 class="mt-4">Seu Histórico de Scripts</h5>
  <p class="text-muted">Mostrando seus 5 scripts mais recentes.</p>
  <?php if (!$runs): ?>
    <div class="alert alert-info">Você ainda não gerou nenhum script.</div>
  <?php else: ?>
    <div class="list-group mb-4">
    <?php foreach ($runs as $r): ?>
      <div class="list-group-item">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div><strong>Gerado em:</strong> <?= htmlspecialchars(date('d/m/Y H:i', strtotime($r['created_at']))) ?></div>
            <div><strong>Blocos selecionados:</strong> <?= (int)$r['total_blocos'] ?></div>
          </div>
          <div class="d-flex gap-2">
            <a class="btn btn-sm btn-outline-primary" href="gerar_script.php?arquivo=<?= urlencode($r['file_relpath']) ?>&download=bat">Baixar .BAT</a>
            <a class="btn btn-sm btn-success" href="gerar_script.php?arquivo=<?= urlencode($r['file_relpath']) ?>&download=zip">Baixar ZIP</a>
            <a class="btn btn-sm btn-warning" href="gerar_reversao.php?run_id=<?= (int)$r['id'] ?>">Gerar Reversão</a>
          </div>
        </div>
        <?php
          $it = $pdo->prepare("SELECT nome FROM user_script_run_items WHERE run_id = ? ORDER BY id");
          $it->execute([$r['id']]);
          $nomes = $it->fetchAll(PDO::FETCH_COLUMN);
        ?>
        <?php if ($nomes): ?>
          <details class="mt-2">
            <summary>Ver blocos selecionados</summary>
            <ul class="mt-2">
              <?php foreach ($nomes as $n): ?>
                <li><?= htmlspecialchars($n) ?></li>
              <?php endforeach; ?>
            </ul>
          </details>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <h5 class="mt-4">Suas Sugestões</h5>
  <?php foreach ($sugestoes as $s): ?>
    <div class="card mb-2">
      <div class="card-body">
        <p><strong>Categoria:</strong> <?= htmlspecialchars($s['categoria'] ?? 'Geral') ?></p>
        <p><?= nl2br(htmlspecialchars($s['texto'])) ?></p>
        <small>Curtidas: <?= (int)$s['curtidas'] ?></small><br>
        <a href="?excluir=<?= (int)$s['id'] ?>" class="btn btn-sm btn-outline-danger mt-2">Excluir</a>
        <?php if ($s['resposta']): ?>
          <div class="mt-2 text-success">Resposta: <?= nl2br(htmlspecialchars($s['resposta'])) ?></div>
        <?php endif; ?>
      </div>
    </div>
  <?php endforeach; ?>
</div>
</body>
</html>
