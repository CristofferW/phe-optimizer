<?php
require_once '../controller/session.php';
require_once '../model/Database.php';
require_once '../controller/helpers.php';
exigirLogin();

$erro = ''; // nova variável p/ feedback

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: dashboard.php');
  exit;
}

// se nenhum checkbox foi selecionado
if (empty($_POST['selecionados']) || !is_array($_POST['selecionados'])) {
  $erro = 'Nenhuma opção foi selecionada. Por favor, escolha pelo menos uma otimização.';
}

if ($erro === '') {
  $pdo = Database::conectar();
  $ids = array_filter(array_map('intval', (array)$_POST['selecionados']));
  if (!$ids) {
    $erro = 'Nenhuma opção válida foi selecionada.';
  } else {
    /* carrega blocos */
    $in  = implode(',', array_fill(0, count($ids), '?'));
    $sql = "SELECT id, nome, comando, reverso FROM comandos WHERE id IN ($in) ORDER BY categoria, ordem, id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($ids);
    $blocos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (!$blocos) $erro = 'Os blocos selecionados não foram encontrados.';
  }
}

if ($erro === '') {
  /* header/footer */
  $baseDir = realpath(__DIR__ . '/../temp');
  $header = $baseDir && file_exists($baseDir.'/header.bat') ? file_get_contents($baseDir.'/header.bat') : '';
  $footer = $baseDir && file_exists($baseDir.'/footer.bat') ? file_get_contents($baseDir.'/footer.bat') : '';

  $label = trim($_POST['label'] ?? 'PHE Optimizer - Script Personalizado');

  /* monta bat */
  $out  = "@echo off\r\n";
  $out .= "rem ===== {$label} =====\r\n\r\n";
  if ($header) $out .= "rem ===== HEADER =====\r\n".nl($header)."\r\n\r\n";

  foreach ($blocos as $b) {
    $nome = $b['nome'] ?: ('ID ' . $b['id']);
    $out .= "rem ===== BLOCO: {$nome} =====\r\n";
    $out .= nl($b['comando']) . "\r\n\r\n";
  }

  if ($footer) $out .= "rem ===== FOOTER =====\r\n".nl($footer)."\r\n";
  $out .= "rem ===== FIM =====\r\n";

  /* salva build */
  $relPath = gerar_build($label, $out);

  /* grava histórico + itens */
  $uid = (int)$_SESSION['usuario_id'];
  $total = count($blocos);

  $insRun = $pdo->prepare("INSERT INTO user_script_runs (user_id, file_relpath, total_blocos, created_at) VALUES (?, ?, ?, NOW())");
  $insRun->execute([$uid, $relPath, $total]);
  $runId = (int)$pdo->lastInsertId();

  $insItem = $pdo->prepare("INSERT INTO user_script_run_items (run_id, comando_id, nome, reverso_text) VALUES (?,?,?,?)");
  foreach ($blocos as $b) {
    $insItem->execute([$runId, (int)$b['id'], (string)$b['nome'], (string)($b['reverso'] ?? '')]);
  }

  /* poda para manter só 5 por usuário */
  podar_user_script_runs($pdo, $uid, 5);

  /* abre visualização */
  header('Location: gerar_script.php?arquivo=' . urlencode($relPath));
  exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Erro ao Gerar Script</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'componentes/navbar.php'; ?>
<div class="container mt-5">
  <div class="alert alert-warning">
    <strong>⚠️ Erro:</strong> <?= htmlspecialchars($erro) ?>
  </div>
  <a href="javascript:history.back()" class="btn btn-outline-secondary">&larr; Voltar e selecionar opções</a>
</div>
</body>
</html>
