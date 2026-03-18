<?php
require_once __DIR__ . '/../controller/session.php';
require_once __DIR__ . '/../controller/helpers.php';
require_once __DIR__ . '/../model/Database.php';
exigirLogin();

$pdo = Database::conectar();

$runId = isset($_GET['run_id']) ? (int)$_GET['run_id'] : 0;
if ($runId <= 0) { header('Location: ../view/perfil.php'); exit; }

$run = $pdo->prepare("SELECT * FROM user_script_runs WHERE id = ? AND user_id = ?");
$run->execute([$runId, $_SESSION['usuario_id']]);
$exec = $run->fetch(PDO::FETCH_ASSOC);
if (!$exec) { http_response_code(404); exit('Histórico não encontrado.'); }

$items = $pdo->prepare("SELECT * FROM user_script_run_items WHERE run_id = ? ORDER BY id");
$items->execute([$runId]);
$items = $items->fetchAll(PDO::FETCH_ASSOC);

/* base/temp + header/footer */
$baseDir = realpath(__DIR__ . '/../temp');
if ($baseDir === false) { http_response_code(500); exit('Pasta temp não encontrada.'); }

$header = file_exists($baseDir.'/header.bat') ? file_get_contents($baseDir.'/header.bat') : '';
$footer = file_exists($baseDir.'/footer.bat') ? file_get_contents($baseDir.'/footer.bat') : '';

/* monta reversão com header/footer */
$label = "PHE Optimizer - Reversão (Run #{$runId})";

$out  = "@echo off\r\n";
$out .= "rem ===== {$label} =====\r\n\r\n";
if ($header) {
  $out .= "rem ===== HEADER =====\r\n" . nl($header) . "\r\n\r\n";
}

$temAlgo = false;
foreach ($items as $it) {
  $nome = preg_replace('/\s+/', ' ', (string)$it['nome']);
  $rev  = (string)($it['reverso_text'] ?? '');
  $out .= "rem ===== REVERTER: {$nome} (ID {$it['comando_id']}) =====\r\n";
  if (trim($rev) === '') {
    $out .= "rem (Sem reversão definida para este bloco)\r\n\r\n";
  } else {
    $out .= nl($rev) . "\r\n\r\n";
    $temAlgo = true;
  }
}

if (!$temAlgo) {
  $out .= "echo Nenhuma reversao disponivel para os blocos deste historico.\r\n\r\n";
}

if ($footer) {
  $out .= "rem ===== FOOTER =====\r\n" . nl($footer) . "\r\n";
}
$out .= "rem ===== FIM DA REVERSAO =====\r\n";

/* salva com nome amigável e abre visualização */
$relPath = gerar_build($label, $out);
header('Location: gerar_script.php?arquivo=' . urlencode($relPath));
exit;
