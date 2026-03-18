<?php
require_once '../controller/session.php';
exigirLogin();
require_once '../model/Database.php';
$pdo = Database::conectar();
$comentarios = $pdo->query("SELECT id, texto, categoria FROM sugestoes ORDER BY curtidas DESC LIMIT 10")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>Dashboard - PHE Optimizer</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .titulo-roxo { color: #7e22ce; }
    #comentarios {
      position: fixed;
      top: 56px; bottom: 0; left: 0; right: 0;
      pointer-events: none; overflow: hidden; padding: 0 20px; box-sizing: border-box; z-index: 0;
    }
    .comentario-balao {
      position: absolute; max-width: 200px; padding: 8px 10px; border-radius: 12px; margin: 5px; font-size: 0.85rem;
      background-color: #f3e8ff; border: 1px solid #c084fc;
      transition: top 0.04s linear, left 0.3s ease, right 0.3s ease;
      white-space: normal; overflow-wrap: break-word; box-shadow: 1px 1px 4px rgba(0,0,0,0.1);
      cursor: pointer; pointer-events: auto;
    }
  </style>
</head>

<body class="tema-<?php echo $_SESSION['tema'] ?? 'claro'; ?>">

  <?php include 'componentes/navbar.php'; ?>

  <div class="container mt-5">
    <h2 class="mb-4">Bem-vindo!</h2>

    <h4 class="mb-2 titulo-roxo">Importantes</h4>
    <div class="list-group mb-4">
      <a href="tutorial_execucao.php" class="list-group-item list-group-item-action list-group-item-warning">Execução do Script</a>
      <a href="ponto_restauracao.php" class="list-group-item list-group-item-action list-group-item-warning">Criar Ponto de Restauração</a>
    </div>

    <h4 class="mb-2">Funcionalidades do Sistema</h4>
    <div class="list-group">
      <a href="otimizacoes_gerais.php" class="list-group-item list-group-item-action">Otimizações Gerais</a>
      <a href="desinstalar_programas.php" class="list-group-item list-group-item-action">Desinstalar Programas</a>
      <!-- Removido o "Restaurar Aplicativos Padrão do Windows" pois já existe no Perfil -->
      <a href="opcoes_energia.php" class="list-group-item list-group-item-action">Ativar Plano de Energia</a>
    </div>
  </div>

  <div id="comentarios"></div>

  <script>
    const comentarios = <?= json_encode($comentarios) ?>;
    const container = document.getElementById('comentarios');

    let index = 0;
    let ativo = true;
    const ativos = new Set();
    const nextSideById = new Map();
    let seedSide = true;
    const SPAWN_MS = 900;

    function sideFor(id) {
      if (nextSideById.has(id)) return nextSideById.get(id);
      const s = seedSide; seedSide = !seedSide; nextSideById.set(id, s); return s;
    }

    function criarComentario(c) {
      ativos.add(c.id);
      const lado = sideFor(c.id);
      const b = document.createElement('div');
      b.className = 'comentario-balao';
      b.innerHTML = `💬 <strong>[${c.categoria}]</strong> ${c.texto}`;
      const pad = 20;
      if (lado) b.style.left = pad + 'px'; else b.style.right = pad + 'px';
      let topPos = window.innerHeight - 80;
      b.style.top = topPos + 'px';
      container.appendChild(b);

      b.addEventListener('click', () => { window.location.href = `sugestoes.php?goto=${c.id}`; });

      const anim = setInterval(() => {
        if (!ativo) {
          clearInterval(anim); b.remove(); ativos.delete(c.id); nextSideById.set(c.id, !lado); return;
        }
        topPos -= 1; b.style.top = topPos + 'px';
        if (topPos <= 56) {
          clearInterval(anim); b.remove(); ativos.delete(c.id); nextSideById.set(c.id, !lado);
        }
      }, 20);
    }

    function tentarSpawn() {
      if (!ativo || comentarios.length === 0) return;
      let tent = 0, pos = index;
      while (tent < comentarios.length && ativos.has(comentarios[pos].id)) {
        pos = (pos + 1) % comentarios.length; tent++;
      }
      if (tent >= comentarios.length) return;
      criarComentario(comentarios[pos]);
      index = (pos + 1) % comentarios.length;
    }

    setInterval(tentarSpawn, SPAWN_MS);
    document.addEventListener('visibilitychange', () => { ativo = document.visibilityState === 'visible'; });
  </script>

</body>
</html>
