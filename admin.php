<?php
require_once __DIR__ . '/controller/session.php';
require_once __DIR__ . '/model/Database.php';
exigirLogin();

/* ======================== Helpers de permissão ======================== */
function ehAdmin(PDO $pdo): bool {
    if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) return true;
    foreach ([$_SESSION['tipo'] ?? null, $_SESSION['role'] ?? null, $_SESSION['papel'] ?? null, $_SESSION['perfil'] ?? null] as $p) {
        if (is_string($p) && strtolower($p) === 'admin') return true;
        if (is_array($p) && in_array('admin', array_map('strtolower', $p), true)) return true;
    }
    if (!empty($_SESSION['usuario_id'])) {
        $pdo2 = Database::conectar();
        $s = $pdo2->prepare("SELECT tipo FROM usuarios WHERE id = ?");
        $s->execute([$_SESSION['usuario_id']]);
        $tipo = strtolower((string)($s->fetchColumn() ?: ''));
        if ($tipo === 'admin') { $_SESSION['tipo'] = 'admin'; return true; }
    }
    return false;
}

$pdo = Database::conectar();
if (!ehAdmin($pdo)) { http_response_code(403); exit('Acesso restrito ao administrador.'); }

/* ======================== Helpers de ordem ======================== */
function abrir_tx(PDO $pdo){ if(!$pdo->inTransaction()) $pdo->beginTransaction(); }
function fechar_tx(PDO $pdo){ if($pdo->inTransaction()) $pdo->commit(); }
function rollback_tx(PDO $pdo){ if($pdo->inTransaction()) $pdo->rollBack(); }

/** normaliza ordem pedida para [1..max+1] dentro da categoria */
function clamp_ordem(PDO $pdo, string $cat, int $ord): int {
    $q = $pdo->prepare("SELECT COALESCE(MAX(ordem),0) FROM comandos WHERE categoria = ?");
    $q->execute([$cat]);
    $max = (int)$q->fetchColumn();
    if ($ord < 1) $ord = 1;
    if ($ord > $max + 1) $ord = $max + 1;
    return $ord;
}
/** abre espaço no destino empurrando ordens >= $ord para +1 */
function abrir_espaco_no_destino(PDO $pdo, string $cat, int $ord): void {
    $u = $pdo->prepare("UPDATE comandos SET ordem = ordem + 1 WHERE categoria = ? AND ordem >= ?");
    $u->execute([$cat, $ord]);
}
/** fecha buraco na origem puxando ordens > $ord para -1 */
function fechar_buraco_no_origem(PDO $pdo, string $cat, int $ord): void {
    $u = $pdo->prepare("UPDATE comandos SET ordem = ordem - 1 WHERE categoria = ? AND ordem > ?");
    $u->execute([$cat, $ord]);
}
/** move dentro da mesma categoria ajustando o intervalo entre old e new */
function mover_na_mesma_categoria(PDO $pdo, string $cat, int $old, int $new): void {
    if ($new === $old) return;
    if ($new > $old) {
        // indo para baixo: quem estava entre old+1..new sobe -1
        $u = $pdo->prepare("UPDATE comandos SET ordem = ordem - 1 WHERE categoria = ? AND ordem BETWEEN ? AND ?");
        $u->execute([$cat, $old + 1, $new]);
    } else {
        // indo para cima: quem estava entre new..old-1 desce +1
        $u = $pdo->prepare("UPDATE comandos SET ordem = ordem + 1 WHERE categoria = ? AND ordem BETWEEN ? AND ?");
        $u->execute([$cat, $new, $old - 1]);
    }
}

/* ======================== Ações ======================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['resposta_id'])) {
    $stmt = $pdo->prepare("UPDATE sugestoes SET resposta = ? WHERE id = ?");
    $stmt->execute([$_POST['resposta_texto'], (int)$_POST['resposta_id']]);
    header('Location: admin.php#sug-'.(int)$_POST['resposta_id']); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comando_nome']) && !isset($_POST['comando_id'])) {
    $nome = trim($_POST['comando_nome']);
    if (!str_ends_with(strtolower($nome), '.bat')) $nome .= '.bat';
    $cat = trim($_POST['comando_categoria']);
    $ord = (int)($_POST['comando_ordem'] ?? 0);
    $rev = $_POST['comando_reverso'] ?? null;
    $cmd = $_POST['comando_texto'];

    abrir_tx($pdo);
    try {
        // se não informado, joga no fim
        $ord = clamp_ordem($pdo, $cat, $ord ?: PHP_INT_MAX);
        abrir_espaco_no_destino($pdo, $cat, $ord);

        $stmt = $pdo->prepare("INSERT INTO comandos (nome, comando, categoria, ordem, reverso) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nome, $cmd, $cat, $ord, $rev]);

        $novoId = (int)$pdo->lastInsertId();
        fechar_tx($pdo);
        header('Location: admin.php#cmd-'.$novoId); exit;
    } catch (Throwable $e) {
        rollback_tx($pdo);
        header('Location: admin.php'); exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comando_id'])) {
    $id   = (int)$_POST['comando_id'];
    $nome = trim($_POST['comando_nome']);
    if (!str_ends_with(strtolower($nome), '.bat')) $nome .= '.bat';
    $newCat = trim($_POST['comando_categoria']);
    $newOrd = (int)($_POST['comando_ordem'] ?? 0);
    $rev = $_POST['comando_reverso'] ?? null;
    $cmd = $_POST['comando_texto'];

    $cur = $pdo->prepare("SELECT categoria, ordem FROM comandos WHERE id = ?");
    $cur->execute([$id]);
    $row = $cur->fetch(PDO::FETCH_ASSOC);
    if (!$row) { header('Location: admin.php'); exit; }
    $oldCat = $row['categoria'];
    $oldOrd = (int)$row['ordem'];

    abrir_tx($pdo);
    try {
        if ($newCat === $oldCat) {
            $newOrd = clamp_ordem($pdo, $newCat, $newOrd ?: $oldOrd);
            mover_na_mesma_categoria($pdo, $newCat, $oldOrd, $newOrd);
        } else {
            $newOrd = clamp_ordem($pdo, $newCat, $newOrd ?: PHP_INT_MAX);
            fechar_buraco_no_origem($pdo, $oldCat, $oldOrd);
            abrir_espaco_no_destino($pdo, $newCat, $newOrd);
        }

        $stmt = $pdo->prepare("UPDATE comandos SET nome=?, comando=?, categoria=?, ordem=?, reverso=? WHERE id=?");
        $stmt->execute([$nome, $cmd, $newCat, $newOrd, $rev, $id]);

        fechar_tx($pdo);
        header('Location: admin.php#cmd-'.$id); exit;
    } catch (Throwable $e) {
        rollback_tx($pdo);
        header('Location: admin.php'); exit;
    }
}

if (isset($_GET['excluir_comando'])) {
    $id = (int)$_GET['excluir_comando'];

    $cur = $pdo->prepare("SELECT categoria, ordem FROM comandos WHERE id = ?");
    $cur->execute([$id]);
    $row = $cur->fetch(PDO::FETCH_ASSOC);

    abrir_tx($pdo);
    try {
        $stmt = $pdo->prepare("DELETE FROM comandos WHERE id = ?");
        $stmt->execute([$id]);

        if ($row) {
            fechar_buraco_no_origem($pdo, $row['categoria'], (int)$row['ordem']);
        }
        fechar_tx($pdo);
    } catch (Throwable $e) {
        rollback_tx($pdo);
    }
    header('Location: admin.php'); exit;
}

/* ======================== Dados ======================== */
$sugestoes = $pdo->query("SELECT s.*, u.email FROM sugestoes s JOIN usuarios u ON s.usuario_id = u.id ORDER BY id DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

$categoriasDefault = ['geral','desinstalar','energia'];
$catsDB = $pdo->query("SELECT DISTINCT categoria FROM comandos ORDER BY categoria")->fetchAll(PDO::FETCH_COLUMN) ?: [];
$categorias = array_values(array_unique(array_merge($categoriasDefault, $catsDB)));

$comandosAll = $pdo->query("SELECT * FROM comandos ORDER BY categoria, ordem, id")->fetchAll(PDO::FETCH_ASSOC);
$comandosByCat = [];
foreach ($comandosAll as $c) { $comandosByCat[$c['categoria']][] = $c; }
foreach ($categorias as $cat) if (!isset($comandosByCat[$cat])) $comandosByCat[$cat] = [];
ksort($comandosByCat);

function cat_id($name) { return 'cat_'.preg_replace('/[^a-z0-9]+/i','_', strtolower($name)); }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Painel Admin - PHE Optimizer</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  textarea{resize:vertical}
  .card{border-radius:10px}
  .cat-header{
    border-left:5px solid #7e22ce; padding:.6rem .75rem; margin:1.2rem 0 .4rem;
    display:flex; align-items:center; justify-content:space-between; background:#f8f9fa; border-radius:.4rem;
    cursor:pointer; user-select:none;
  }
  .chevron{transition:.2s}
  .collapsed .chevron{transform:rotate(-90deg)}
  .flash { animation: flash-pulse .9s ease-in-out 1; box-shadow:0 0 0 3px rgba(126,34,206,.25); }
  @keyframes flash-pulse { 0%{background:#fff3cd;} 50%{background:#ffe8a1;} 100%{background:#fff;} }
</style>
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <span class="navbar-brand">Painel de Administração</span>
    <a href="view/dashboard.php" class="btn btn-outline-light btn-sm">Voltar ao Site</a>
  </div>
</nav>

<div class="container mt-4">
  <h3>Painel de Administração</h3>

  <!-- SUGESTÕES -->
  <h5 class="mt-4">Últimas Sugestões dos Usuários</h5>
  <?php foreach ($sugestoes as $s): ?>
    <div class="card mb-2" id="sug-<?= (int)$s['id'] ?>">
      <div class="card-body">
        <p><strong>Email:</strong> <?= htmlspecialchars($s['email']) ?></p>
        <p><strong>Categoria:</strong> <?= htmlspecialchars($s['categoria']) ?></p>
        <p><?= nl2br(htmlspecialchars($s['texto'])) ?></p>
        <small>Curtidas: <?= (int)$s['curtidas'] ?></small><br>
        <?php if (!empty($s['resposta'])): ?>
          <div class="mt-2 text-success">Resposta: <?= nl2br(htmlspecialchars($s['resposta'])) ?></div>
        <?php endif; ?>
        <form method="post" class="mt-2">
          <input type="hidden" name="resposta_id" value="<?= (int)$s['id'] ?>">
          <textarea name="resposta_texto" class="form-control" placeholder="Responder..."><?= htmlspecialchars($s['resposta'] ?? '') ?></textarea>
          <button class="btn btn-sm btn-success mt-1">Responder</button>
        </form>
        <form method="post" action="view/excluir_sugestao.php" class="mt-1" onsubmit="return confirm('Excluir esta sugestão?');">
          <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
          <button class="btn btn-sm btn-danger">Excluir</button>
        </form>
      </div>
    </div>
  <?php endforeach; ?>

  <div class="text-end mb-4">
    <a href="todas_sugestoes.php" class="btn btn-outline-primary">Ver todas as sugestões</a>
  </div>

  <!-- ADICIONAR BLOCO -->
  <h5 class="mt-4">Adicionar Bloco de Script</h5>
  <form method="post" class="mb-3">
    <input type="text" name="comando_nome" class="form-control mb-2" placeholder="Nome do bloco (.bat será adicionado)" required>

    <div class="row g-2">
      <div class="col-md-6">
        <label class="form-label">Categoria</label>
        <select name="comando_categoria" class="form-select" required>
          <?php foreach ($categorias as $cat): ?>
            <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars(ucfirst($cat)) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Ordem</label>
        <input type="number" name="comando_ordem" class="form-control" placeholder="Ordem (1..)" value="0">
      </div>
    </div>

    <label class="form-label mt-2">Conteúdo do bloco (.bat)</label>
    <textarea name="comando_texto" class="form-control mb-2" rows="5" placeholder="Conteúdo do bloco .bat" required></textarea>

    <label class="form-label">Reversão (opcional)</label>
    <textarea name="comando_reverso" class="form-control mb-2" rows="4" placeholder="Conteúdo de reversão (opcional)"></textarea>

    <button class="btn btn-primary">Adicionar</button>
  </form>

  <!-- CONTROLES GERAIS -->
  <div class="d-flex gap-2 mb-2">
    <button id="btnExpandAll" class="btn btn-sm btn-outline-secondary">Expandir tudo</button>
    <button id="btnCollapseAll" class="btn btn-sm btn-outline-secondary">Recolher tudo</button>
  </div>

  <!-- LISTA DE BLOCOS POR CATEGORIA -->
  <h5 class="mt-3">Blocos por Categoria</h5>

  <?php foreach ($comandosByCat as $cat => $lista):
        $catId = cat_id($cat); ?>
    <div class="cat-header collapsed" data-cat="<?= $catId ?>">
      <strong><?= htmlspecialchars(ucfirst($cat)) ?></strong>
      <span class="chevron">▸</span>
    </div>
    <div id="<?= $catId ?>" class="category-body" style="display:none;">
      <?php if (!$lista): ?>
        <div class="alert alert-light">Nenhum bloco nesta categoria.</div>
      <?php else: ?>
        <ul class="list-group mb-4">
        <?php foreach ($lista as $c): ?>
          <li class="list-group-item mb-2" id="cmd-<?= (int)$c['id'] ?>">
            <form method="post" class="d-flex flex-column gap-2">
              <input type="hidden" name="comando_id" value="<?= (int)$c['id'] ?>">
              <input type="text" name="comando_nome" class="form-control" value="<?= htmlspecialchars($c['nome']) ?>" required>

              <div class="row g-2">
                <div class="col-md-6">
                  <label class="form-label mb-0 small">Categoria</label>
                  <select name="comando_categoria" class="form-select">
                    <?php foreach ($categorias as $opt): ?>
                      <option value="<?= htmlspecialchars($opt) ?>" <?= $opt===$c['categoria'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars(ucfirst($opt)) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label mb-0 small">Ordem</label>
                  <input type="number" name="comando_ordem" class="form-control" value="<?= (int)$c['ordem'] ?>">
                </div>
              </div>

              <div>
                <label class="form-label mb-0 small">Conteúdo do bloco (.bat)</label>
                <textarea name="comando_texto" class="form-control" rows="5" required><?= htmlspecialchars($c['comando']) ?></textarea>
              </div>
              <div>
                <label class="form-label mb-0 small">Reversão (opcional)</label>
                <textarea name="comando_reverso" class="form-control" rows="4" placeholder="Reversão (opcional)"><?= htmlspecialchars($c['reverso'] ?? '') ?></textarea>
              </div>

              <div class="d-flex gap-2">
                <button class="btn btn-sm btn-success">Salvar</button>
                <a href="?excluir_comando=<?= (int)$c['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Excluir este bloco?')">Excluir</a>
              </div>
            </form>
          </li>
        <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>

<script>
(function(){
  /* ---------- manter estado de categorias ---------- */
  const headers = document.querySelectorAll('.cat-header');
  const LS_CAT = 'admin_cat_states';
  function loadCat(){ try{ return JSON.parse(localStorage.getItem(LS_CAT)||'{}'); }catch(e){ return {}; } }
  function saveCat(m){ localStorage.setItem(LS_CAT, JSON.stringify(m)); }
  const state = loadCat();

  headers.forEach(h=>{
    const catId = h.dataset.cat;
    const body = document.getElementById(catId);
    const open = state[catId] ?? false;
    body.style.display = open ? '' : 'none';
    h.classList.toggle('collapsed', !open);
    h.addEventListener('click', ()=>{
      const isOpen = body.style.display !== 'none';
      body.style.display = isOpen ? 'none' : '';
      h.classList.toggle('collapsed', isOpen);
      state[catId] = !isOpen;
      saveCat(state);
    });
  });

  document.getElementById('btnExpandAll').addEventListener('click', ()=>{
    headers.forEach(h=>{
      const id = h.dataset.cat, body = document.getElementById(id);
      body.style.display = ''; h.classList.remove('collapsed'); state[id] = true;
    });
    saveCat(state);
  });
  document.getElementById('btnCollapseAll').addEventListener('click', ()=>{
    headers.forEach(h=>{
      const id = h.dataset.cat, body = document.getElementById(id);
      body.style.display = 'none'; h.classList.add('collapsed'); state[id] = false;
    });
    saveCat(state);
  });

  /* ---------- abrir categoria do item do hash + destaque ---------- */
  function openCategoryFor(el){
    let body = el.closest('.category-body');
    if (!body) return;
    const header = document.querySelector('.cat-header[data-cat="'+body.id+'"]');
    if (header && body.style.display === 'none') {
      header.click(); // abre e persiste estado
    }
  }

  const hash = location.hash.replace('#','');
  if (hash) {
    const target = document.getElementById(hash);
    if (target) {
      openCategoryFor(target);
      target.classList.add('flash');
      target.scrollIntoView({behavior:'smooth', block:'start'});
      setTimeout(()=>target.classList.remove('flash'), 1200);
    }
  } else {
    /* ---------- restaurar scroll se não houver hash ---------- */
    const LS_SCROLL = 'admin_scrollY';
    const y = +(localStorage.getItem(LS_SCROLL) || 0);
    if (y > 0) window.scrollTo({top: y});
    window.addEventListener('beforeunload', ()=> {
      localStorage.setItem(LS_SCROLL, String(window.scrollY||0));
    });
  }
})();
</script>

</body>
</html>
