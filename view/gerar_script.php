<?php
require_once __DIR__ . '/../controller/session.php';
require_once __DIR__ . '/../model/Database.php';
require_once __DIR__ . '/../controller/helpers.php';

exigirLogin();

$pdo = Database::conectar();
function ehAdmin(PDO $pdo): bool {
  if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) return true;
  foreach ([$_SESSION['tipo'] ?? null, $_SESSION['role'] ?? null, $_SESSION['papel'] ?? null, $_SESSION['perfil'] ?? null] as $p) {
    if (is_string($p) && strtolower($p) === 'admin') return true;
    if (is_array($p) && in_array('admin', array_map('strtolower', $p), true)) return true;
  }
  if (!empty($_SESSION['usuario_id'])) {
    $s = $pdo->prepare("SELECT tipo FROM usuarios WHERE id=?");
    $s->execute([$_SESSION['usuario_id']]);
    $t = strtolower((string)($s->fetchColumn() ?: ''));
    if ($t === 'admin') { $_SESSION['tipo'] = 'admin'; return true; }
  }
  return false;
}
$isAdmin = ehAdmin($pdo);

/* path seguro dentro de /temp */
$baseDir = realpath(__DIR__ . '/../temp');
if ($baseDir === false) { http_response_code(500); exit; }

$req = $_GET['arquivo'] ?? '';
$clean = str_replace(['..','\\'], ['/','/'], $req);
$path = realpath($baseDir . '/' . $clean);
if ($path === false || strpos($path, $baseDir) !== 0 || !file_exists($path)) { http_response_code(404); exit; }

$nome = basename($path);
$ext  = strtolower(pathinfo($path, PATHINFO_EXTENSION));
$download = $_GET['download'] ?? '';

/* downloads */
if ($download) {
  if ($download === 'bat') {
    if ($ext === 'bat') {
      header('Content-Type: application/octet-stream');
      header('Content-Disposition: attachment; filename="'.$nome.'"');
      header('Content-Length: '.filesize($path));
      readfile($path); exit;
    } elseif ($ext === 'zip') {
      $zip = new ZipArchive;
      if ($zip->open($path) === TRUE) {
        $idx = -1;
        for ($i=0; $i<$zip->numFiles; $i++) {
          $n = $zip->getNameIndex($i);
          if (strtolower(pathinfo($n, PATHINFO_EXTENSION))==='bat') { $idx=$i; break; }
        }
        if ($idx>=0) {
          $batName = basename($zip->getNameIndex($idx));
          $batData = $zip->getFromIndex($idx);
          $zip->close();
          header('Content-Type: application/octet-stream');
          header('Content-Disposition: attachment; filename="'.$batName.'"');
          header('Content-Length: '.strlen($batData));
          echo $batData; exit;
        }
        $zip->close();
      }
      http_response_code(400); exit;
    }
  } elseif ($download === 'zip') {
    $batPath = $path;
    if ($ext === 'zip') {
      $base = pathinfo($nome, PATHINFO_FILENAME);
      $batPath = $baseDir . '/' . $base . '.bat';
      if (!file_exists($batPath)) { http_response_code(400); exit; }
    } elseif ($ext !== 'bat') { http_response_code(400); exit; }

    $tmp = tempnam($baseDir, 'zip_'); $zipPath = $tmp.'.zip'; rename($tmp,$zipPath);
    $zip = new ZipArchive;
    if ($zip->open($zipPath, ZipArchive::CREATE|ZipArchive::OVERWRITE)!==TRUE){ @unlink($zipPath); http_response_code(500); exit; }
    $zip->addFile($batPath, basename($batPath)); $zip->close();
    header('Content-Type: application/zip');
    $nice = preg_replace('/\.bat$/i','', basename($batPath));
    header('Content-Disposition: attachment; filename="'.$nice.'.zip"');
    header('Content-Length: '.filesize($zipPath));
    readfile($zipPath); @unlink($zipPath); exit;
  }
  http_response_code(400); exit;
}

/* filtro de preview: remove HEADER/FOOTER/BANNER */
function filtrar_preview($txt) {
  if (!is_string($txt) || $txt==='') return $txt;
  $nl = str_replace(["\r\n","\r"], "\n", $txt);
  $nl = preg_replace('/^rem\s*=====.*?PHE Optimizer.*?=====\s*\n/mi', '', $nl);
  $nl = preg_replace('/rem\s*===== HEADER =====.*?(?=rem\s*=====)/is', '', $nl);
  $nl = preg_replace('/rem\s*===== FOOTER =====.*$/is', '', $nl);
  $nl = preg_replace('/\n?rem\s*===== FIM =====.*$/is', '', $nl);
  $nl = preg_replace('/^\s*@echo\s+off\s*\n/i', '', $nl, 1);
  $nl = preg_replace("/\n{3,}/", "\n\n", $nl);
  return trim($nl);
}

/* lê conteúdo */
$conteudo = '(indisponível)';
if ($ext === 'zip') {
  $zip = new ZipArchive;
  if ($zip->open($path) === TRUE) {
    $raw = $zip->numFiles>0 ? ($zip->getFromIndex(0) ?: '(erro ao ler)') : '(zip vazio)';
    $zip->close();
    $conteudo = filtrar_preview($raw);
  }
} elseif ($ext === 'bat') {
  $conteudo = filtrar_preview(file_get_contents($path));
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Script Gerado</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    pre{background:#f8f9fa;padding:1rem;border:1px solid #ddd;border-radius:5px;white-space:pre-wrap}
    .btn-voltar{transition:.3s}.btn-voltar:hover{transform:translateX(-5px)}
  </style>
</head>
<body>
<?php include __DIR__ . '/componentes/navbar.php'; ?>
<div class="container mt-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <a href="dashboard.php" class="btn btn-outline-secondary btn-voltar">&larr; Voltar</a>
    <?php if ($isAdmin): ?>
      <div class="d-flex gap-2">
        <a href="../admin.php" class="btn btn-outline-dark">Painel Admin</a>
        <?php if ($ext==='bat'): ?>
          <a href="../editar_arquivo.php?arquivo=<?= urlencode($nome) ?>" class="btn btn-primary">Editar este script</a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>

  <h3>Visualização do Script</h3>
  <pre><?= htmlspecialchars($conteudo) ?></pre>

  <div class="d-flex gap-2 mt-3">
    <a href="?arquivo=<?= urlencode($clean) ?>&download=bat" class="btn btn-outline-primary">Baixar .BAT</a>
    <a href="?arquivo=<?= urlencode($clean) ?>&download=zip" class="btn btn-success">Baixar ZIP</a>
  </div>
</div>
</body>
</html>
