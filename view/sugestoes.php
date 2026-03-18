<?php
require_once '../controller/session.php';
exigirLogin();
require_once '../model/Database.php';
$pdo = Database::conectar();

/* ---------- Ordenação / filtros ---------- */
$ord = $_GET['ord'] ?? 'likes'; // likes | recent | answered
$orders = [
  'likes'    => 's.curtidas DESC, s.id DESC',
  'recent'   => 's.id DESC',
  'answered' => 's.resposta IS NULL, s.id DESC' // respondidas primeiro
];
if (!isset($orders[$ord])) $ord = 'likes';

/* ---------- Paginação ---------- */
$porPagina = 20;
$p = max(1, (int)($_GET['p'] ?? 1));
$offset = ($p - 1) * $porPagina;

/* ---------- categorias disponíveis para sugestão ---------- */
$categoriasSugestoes = ['Geral', 'Desinstalar Programas', 'Opções de Energia'];

/* ---------- Criar sugestão ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['texto'])) {
  $categoria = $_POST['categoria'] ?? 'Geral';
  if (!in_array($categoria, $categoriasSugestoes, true)) {
    $categoria = 'Geral';
  }
  $texto = substr(trim($_POST['texto']), 0, 200);
  if ($texto !== '') {
    $stmt = $pdo->prepare("INSERT INTO sugestoes (usuario_id, texto, categoria, curtidas) VALUES (?, ?, ?, 0)");
    $stmt->execute([$_SESSION['usuario_id'], $texto, $categoria]);
  }
  header('Location: sugestoes.php');
  exit;
}

/* ---------- Curtir ---------- */
if (isset($_GET['like'])) {
  $idSugestao = (int)$_GET['like'];
  $usuario = (int)$_SESSION['usuario_id'];

  $verifica = $pdo->prepare("SELECT 1 FROM sugestoes_likes WHERE sugestao_id = ? AND usuario_id = ?");
  $verifica->execute([$idSugestao, $usuario]);

  if (!$verifica->fetchColumn()) {
    $pdo->prepare("UPDATE sugestoes SET curtidas = curtidas + 1 WHERE id = ?")->execute([$idSugestao]);
    $pdo->prepare("INSERT INTO sugestoes_likes (sugestao_id, usuario_id) VALUES (?, ?)")->execute([$idSugestao, $usuario]);
  }

  $q = [];
  if (isset($_GET['ord'])) $q['ord'] = $_GET['ord'];
  if (isset($_GET['p']))   $q['p'] = $_GET['p'];
  $qs = $q ? ('?' . http_build_query($q)) : '';
  header('Location: sugestoes.php' . $qs);
  exit;
}

/* ---------- Buscar sugestões ---------- */
$sql = "SELECT s.*, u.nome
        FROM sugestoes s
        JOIN usuarios u ON s.usuario_id = u.id
        ORDER BY {$orders[$ord]}
        LIMIT ? OFFSET ?";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(1, $porPagina, PDO::PARAM_INT);
$stmt->bindValue(2, $offset, PDO::PARAM_INT);
$stmt->execute();
$sugestoes = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* ---------- Quais o usuário já curtiu ---------- */
$liked = [];
if (!empty($_SESSION['usuario_id'])) {
  $q = $pdo->prepare("SELECT sugestao_id FROM sugestoes_likes WHERE usuario_id = ?");
  $q->execute([$_SESSION['usuario_id']]);
  $liked = array_map('intval', $q->fetchAll(PDO::FETCH_COLUMN));
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>Sugestões</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    @keyframes destaque-pulso {
      0% {
        transform: scale(1);
        background-color: #fff3cd;
      }

      50% {
        transform: scale(1.05);
        background-color: #ffeeba;
      }

      100% {
        transform: scale(1);
        background-color: #fff3cd;
      }
    }

    .sugestao-destaque {
      animation: destaque-pulso 0.6s ease-in-out 3;
    }

    /* top 1/2/3 */
    @keyframes roxo-glow1 {
      0% {
        box-shadow: 0 0 0 0 rgba(147, 51, 234, .5)
      }

      50% {
        box-shadow: 0 0 20px 4px rgba(147, 51, 234, .8)
      }

      100% {
        box-shadow: 0 0 0 0 rgba(147, 51, 234, .5)
      }
    }

    @keyframes roxo-glow2 {
      0% {
        box-shadow: 0 0 0 0 rgba(168, 85, 247, .3)
      }

      50% {
        box-shadow: 0 0 14px 3px rgba(168, 85, 247, .5)
      }

      100% {
        box-shadow: 0 0 0 0 rgba(168, 85, 247, .3)
      }
    }

    @keyframes roxo-glow3 {
      0% {
        box-shadow: 0 0 0 0 rgba(196, 128, 255, .2)
      }

      50% {
        box-shadow: 0 0 10px 2px rgba(196, 128, 255, .3)
      }

      100% {
        box-shadow: 0 0 0 0 rgba(196, 128, 255, .2)
      }
    }

    .card.top1 {
      border: 3px solid #9333ea !important;
      animation: roxo-glow1 2s ease-in-out infinite;
      border-radius: .75rem;
    }

    .card.top2 {
      border: 2px solid #a855f7 !important;
      animation: roxo-glow2 2s ease-in-out infinite;
      border-radius: .75rem;
    }

    .card.top3 {
      border: 2px solid #c084fc !important;
      animation: roxo-glow3 2s ease-in-out infinite;
      border-radius: .75rem;
    }

    /* Categorias e status com contraste corrigido */
    .badge-cat {
      background: #a56eff;
      /* roxo/lilás mais escuro e vivo */
      color: #ffffff;
      /* texto branco que agora tem contraste suficiente */
      border: 1px solid #5b21b6;
      font-weight: 600;
    }

    .badge-answered {
      background: #6ee7a0;
      /* verde mais saturado */
      color: #064e23;
      /* verde escuro no texto para legibilidade */
      border: 1px solid #15803d;
      font-weight: 600;
    }

    .card-header-lite {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: .75rem;
    }

    .pill-like {
      white-space: nowrap;
    }

    .pill-like .count {
      margin-left: .35rem;
      font-weight: 600;
    }

    .txt-clamp {
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .ver-mais {
      cursor: pointer;
      color: #7e22ce;
      font-weight: 500;
    }

    .toolbar .btn {
      border-radius: 999px;
    }
  </style>
</head>

<body>
  <?php include 'componentes/navbar.php'; ?>

  <div class="container mt-5">
    <h3 class="mb-3">Sugestões de Otimização</h3>

    <!-- Filtros / ordenação -->
    <div class="d-flex align-items-center gap-2 toolbar mb-3">
      <a class="btn btn-sm <?= $ord === 'likes' ? 'btn-primary' : 'btn-outline-primary' ?>" href="?ord=likes">Mais curtidas</a>
      <a class="btn btn-sm <?= $ord === 'recent' ? 'btn-primary' : 'btn-outline-primary' ?>" href="?ord=recent">Recentes</a>
      <a class="btn btn-sm <?= $ord === 'answered' ? 'btn-primary' : 'btn-outline-primary' ?>" href="?ord=answered">Respondidas</a>
    </div>

    <!-- Nova sugestão -->
    <form method="post" class="mb-4">
      <div class="row g-2">
        <div class="col-md-3">
          <select name="categoria" class="form-select" required>
            <?php foreach ($categoriasSugestoes as $cat): ?>
              <option value="<?= htmlspecialchars($cat) ?>"><?= htmlspecialchars($cat) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-9">
          <textarea name="texto" id="texto-sugestao" class="form-control" maxlength="200" placeholder="Digite sua sugestão... (máx. 200 caracteres)" required></textarea>
          <div class="text-end mt-1"><small id="contador">0 / 200</small></div>
        </div>
      </div>
      <button class="btn btn-success mt-2">Enviar</button>
    </form>

    <!-- Lista de sugestões -->
    <?php
    $rank = 0;
    foreach ($sugestoes as $s):
      $rank++;
      $classeTop = ($rank === 1 ? ' top1' : ($rank === 2 ? ' top2' : ($rank === 3 ? ' top3' : '')));
      $jaCurtiu = in_array((int)$s['id'], $liked, true);
    ?>
      <div class="card mb-2<?= $classeTop ?>" id="sugestao-<?= (int)$s['id'] ?>">
        <div class="card-body">
          <div class="card-header-lite mb-2">
            <div class="d-flex align-items-center gap-2">
              <span class="badge badge-cat"><?= htmlspecialchars($s['categoria'] ?? 'Geral') ?></span>
              <?php if (!empty($s['resposta'])): ?>
                <span class="badge badge-answered">Respondida</span>
              <?php endif; ?>
            </div>
            <div class="pill-like">
              <a href="?like=<?= (int)$s['id'] ?>&ord=<?= urlencode($ord) ?>&p=<?= (int)$p ?>"
                class="btn btn-sm <?= $jaCurtiu ? 'btn-primary' : 'btn-outline-primary' ?>"
                <?= $jaCurtiu ? 'aria-disabled="true" tabindex="-1"' : '' ?>>
                💜 <span class="count"><?= (int)$s['curtidas'] ?></span>
              </a>
            </div>
          </div>

          <div class="mt-2">
            <p class="m-0 txt-clamp" data-full="<?= htmlspecialchars($s['texto']) ?>">
              <?= nl2br(htmlspecialchars($s['texto'])) ?>
            </p>
            <small class="ver-mais d-none">ver mais</small>
          </div>

          <div class="mt-2 text-muted small d-flex justify-content-between">
            <span>por <?= htmlspecialchars($s['nome']) ?></span>
          </div>

          <?php if (!empty($s['resposta'])): ?>
            <div class="alert alert-success mt-3 mb-0 py-2">
              <strong>Resposta:</strong> <?= nl2br(htmlspecialchars($s['resposta'])) ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>

    <!-- Paginação leve -->
    <div class="d-flex justify-content-center my-3">
      <?php if (count($sugestoes) === $porPagina): ?>
        <a class="btn btn-outline-secondary" href="?ord=<?= urlencode($ord) ?>&p=<?= $p + 1 ?>">Carregar mais</a>
      <?php elseif ($p > 1): ?>
        <a class="btn btn-outline-secondary" href="?ord=<?= urlencode($ord) ?>&p=<?= $p - 1 ?>">Voltar</a>
      <?php endif; ?>
    </div>
  </div>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      // contador de caracteres
      const textarea = document.getElementById('texto-sugestao');
      const contador = document.getElementById('contador');
      if (textarea && contador) {
        contador.innerText = `${textarea.value.length} / 200`;
        textarea.addEventListener('input', () => {
          contador.innerText = `${textarea.value.length} / 200`;
        });
      }

      // destaque via ?goto=ID
      const urlParams = new URLSearchParams(window.location.search);
      const gotoId = urlParams.get("goto");
      if (gotoId) {
        const el = document.getElementById("sugestao-" + gotoId);
        if (el) {
          el.scrollIntoView({
            behavior: "smooth",
            block: "start"
          });
          el.classList.add("sugestao-destaque");
          setTimeout(() => el.classList.remove("sugestao-destaque"), 2000);
        }
      }

      // "ver mais" simples
      document.querySelectorAll('.txt-clamp').forEach(p => {
        const full = p.dataset.full || p.textContent;
        const vm = p.parentElement.querySelector('.ver-mais');
        if (full && full.length > 160 && vm) {
          vm.classList.remove('d-none');
          vm.addEventListener('click', () => {
            p.classList.remove('txt-clamp');
            vm.remove();
          });
        }
      });
    });
  </script>
</body>

</html>