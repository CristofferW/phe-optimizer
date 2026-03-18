<?php
require_once __DIR__ . '/../controller/session.php';
require_once __DIR__ . '/../controller/helpers.php';
require_once __DIR__ . '/../model/Database.php';
exigirLogin();

$pdo = Database::conectar();

/* busca o bloco único da categoria energia */
$bloco = $pdo->query("SELECT id, nome, comando, reverso FROM comandos WHERE categoria='energia' ORDER BY id LIMIT 1")->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!$bloco) {
    echo "<script>alert('Nenhum comando de energia encontrado no sistema.');history.back();</script>";
    exit;
  }

  $baseDir = realpath(__DIR__ . '/../temp');
  if ($baseDir === false) { http_response_code(500); exit('Pasta temp não encontrada.'); }

  $header = file_exists($baseDir.'/header.bat') ? file_get_contents($baseDir.'/header.bat') : '';
  $footer = file_exists($baseDir.'/footer.bat') ? file_get_contents($baseDir.'/footer.bat') : '';

  $label = "PHE Optimizer - Energia (Ultimate Performance)";

  $out  = "@echo off\r\n";
  $out .= "rem ===== {$label} =====\r\n\r\n";
  if ($header) $out .= "rem ===== HEADER =====\r\n".nl($header)."\r\n\r\n";
  $out .= "rem ===== ATIVAR ULTIMATE PERFORMANCE =====\r\n".nl($bloco['comando'])."\r\n\r\n";
  if ($footer) $out .= "rem ===== FOOTER =====\r\n".nl($footer)."\r\n";
  $out .= "rem ===== FIM =====\r\n";

  $relPath = gerar_build($label, $out);
  $uid = (int)$_SESSION['usuario_id'];

  $pdo->beginTransaction();
  try {
    $insRun = $pdo->prepare("INSERT INTO user_script_runs (user_id, file_relpath, total_blocos, created_at) VALUES (?, ?, ?, NOW())");
    $insRun->execute([$uid, $relPath, 1]);
    $runId = (int)$pdo->lastInsertId();

    $insItem = $pdo->prepare("INSERT INTO user_script_run_items (run_id, comando_id, nome, reverso_text) VALUES (?,?,?,?)");
    $insItem->execute([$runId, (int)$bloco['id'], (string)$bloco['nome'], (string)($bloco['reverso'] ?? '')]);

    podar_user_script_runs($pdo, $uid, 5);
    $pdo->commit();
  } catch (Throwable $e) {
    $pdo->rollBack();
    http_response_code(500);
    exit('Erro ao registrar histórico.');
  }

  header('Location: gerar_script.php?arquivo=' . urlencode($relPath));
  exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Opções de Energia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .btn-voltar{transition:.3s}.btn-voltar:hover{transform:translateX(-5px)}
  </style>
</head>
<body>
<?php include __DIR__ . '/componentes/navbar.php'; ?>

<div class="container mt-5">
  <a href="dashboard.php" class="btn btn-outline-secondary mb-4 btn-voltar">&larr; Voltar ao Dashboard</a>
  <h3>Ativar Plano de Energia (Ultimate Performance)</h3>

  <p>
    O plano <strong>Ultimate Performance</strong> foi desenvolvido pela Microsoft para eliminar micro-latências e
    garantir o desempenho máximo do sistema. Ele é ideal para:
  </p>
  <ul>
    <li>Desktops e notebooks conectados à energia (sem modo de bateria)</li>
    <li>Usuários que realizam tarefas pesadas, como jogos, edição de vídeo, renderização e desenvolvimento</li>
    <li>Situações onde o consumo de energia não é uma preocupação</li>
  </ul>

  <p>
    Ao ativar este plano, o Windows desativa otimizações de economia de energia e prioriza a performance total do hardware.
    <br>⚠️ <strong>Em notebooks:</strong> o uso prolongado pode reduzir a autonomia da bateria — recomendado usar apenas enquanto o carregador estiver conectado.
  </p>

  <form method="post" class="mt-4">
    <button type="submit" class="btn btn-primary">Ativar Ultimate Performance</button>
  </form>
</div>
</body>
</html>
