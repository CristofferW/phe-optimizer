<?php
require_once __DIR__ . '/../controller/session.php';
require_once __DIR__ . '/../model/Database.php';
require_once __DIR__ . '/../controller/helpers.php';
exigirLogin();

$pdo = Database::conectar();
$blocos = $pdo->query("SELECT id, nome FROM comandos WHERE categoria='desinstalar' ORDER BY ordem, id")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Desinstalar Programas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include __DIR__ . '/componentes/navbar.php'; ?>

<div class="container mt-4">
  <a href="dashboard.php" class="btn btn-outline-secondary mb-4">&larr; Voltar ao Dashboard</a>
  <h3>Desinstalar Programas do Windows</h3>

  <form id="form-desinstalar" method="post" action="gerar_personalizado.php">
    <div class="form-check mb-2">
      <input class="form-check-input" type="checkbox" id="checkAll">
      <label class="form-check-label" for="checkAll"><strong>Selecionar tudo</strong></label>
    </div>

    <?php foreach ($blocos as $b): ?>
      <?php $nomeLimpo = nome_sem_ext($b['nome']); ?>
      <div class="form-check mb-2">
        <input class="form-check-input item" type="checkbox" name="selecionados[]" value="<?= (int)$b['id'] ?>" id="b<?= (int)$b['id'] ?>">
        <label class="form-check-label" for="b<?= (int)$b['id'] ?>"><?= htmlspecialchars($nomeLimpo) ?></label>
      </div>
    <?php endforeach; ?>

    <input type="hidden" name="label" value="PHE Optimizer - Desinstalar Programas">
    <button type="submit" class="btn btn-danger mt-3">Gerar Script</button>
  </form>
</div>

<script>
  // Selecionar tudo
  document.getElementById('checkAll').addEventListener('change', e=>{
    document.querySelectorAll('.item').forEach(ch => ch.checked = e.target.checked);
  });

  // Validação básica (client-side)
  document.getElementById('form-desinstalar').addEventListener('submit', (e)=>{
    const any = Array.from(document.querySelectorAll('.item')).some(ch => ch.checked);
    if (!any) {
      e.preventDefault();
      alert('Selecione pelo menos um item para desinstalar.');
    }
  });
</script>
</body>
</html>
