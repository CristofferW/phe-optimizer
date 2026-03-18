<?php
require_once __DIR__ . '/controller/session.php';
require_once __DIR__ . '/model/Database.php';
exigirLogin();

$pdo = Database::conectar();
function ehAdmin(PDO $pdo): bool {
    if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) return true;
    $possiveis = [$_SESSION['tipo'] ?? null, $_SESSION['role'] ?? null, $_SESSION['papel'] ?? null, $_SESSION['perfil'] ?? null];
    foreach ($possiveis as $p) { if (is_string($p) && strtolower($p) === 'admin') return true; if (is_array($p) && in_array('admin', array_map('strtolower',$p), true)) return true; }
    if (!empty($_SESSION['usuario_id'])) { $s=$pdo->prepare("SELECT tipo FROM usuarios WHERE id=?"); $s->execute([$_SESSION['usuario_id']]); $tipo=strtolower((string)($s->fetchColumn()?:'')); if ($tipo==='admin'){$_SESSION['tipo']='admin'; return true;} }
    return false;
}
if (!ehAdmin($pdo)) { http_response_code(403); exit('Acesso restrito ao administrador.'); }

if (!isset($_GET['arquivo'])) { header('Location: admin.php'); exit; }

$nome = basename($_GET['arquivo']);
$baseDir = realpath(__DIR__ . '/temp');
if ($baseDir === false) { http_response_code(500); exit('Pasta temp não encontrada.'); }
$caminho = $baseDir . DIRECTORY_SEPARATOR . $nome;

if (!file_exists($caminho)) { header('Location: admin.php'); exit; }
if (strtolower(pathinfo($caminho, PATHINFO_EXTENSION)) !== 'bat') { http_response_code(400); exit('Somente arquivos .bat podem ser editados.'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conteudo = $_POST['conteudo'] ?? '';
    file_put_contents($caminho, $conteudo);
    header('Location: admin.php'); exit;
}

$conteudo = file_get_contents($caminho);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Arquivo <?= htmlspecialchars($nome) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>textarea{width:100%;height:420px;font-family:monospace;font-size:14px}</style>
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a href="admin.php" class="btn btn-outline-light btn-sm">⬅ Voltar</a>
    <span class="navbar-brand">Editar Script</span>
  </div>
</nav>
<div class="container mt-4">
  <h3>Editando: <?= htmlspecialchars($nome) ?></h3>
  <form method="post">
    <textarea name="conteudo"><?= htmlspecialchars($conteudo) ?></textarea>
    <div class="mt-2 d-flex gap-2">
      <button class="btn btn-success">Salvar</button>
      <a href="admin.php" class="btn btn-secondary">Cancelar</a>
      <a class="btn btn-outline-primary" href="view/gerar_script.php?arquivo=<?= urlencode($nome) ?>">Visualizar / Baixar</a>
    </div>
  </form>
</div>
</body>
</html>
