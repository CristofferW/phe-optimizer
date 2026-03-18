<?php
require_once '../controller/AuthController.php';
$erro = AuthController::login();
$welcome = isset($_GET['welcome']) ? true : false;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Login – PHE Optimizer</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    html, body { margin:0; padding:0; height:100%; overflow:hidden; }
    body { color:#fff; font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; }
    #matrix { position:fixed; inset:0; z-index:-1; }
    .wrap { min-height:100vh; display:flex; align-items:center; justify-content:center; padding:32px; }
    .glass {
      width: min(420px, 92vw);
      background: rgba(20,20,24,.68);
      border: 1px solid rgba(255,255,255,.08);
      backdrop-filter: blur(10px);
      border-radius: 16px;
      box-shadow: 0 20px 60px rgba(0,0,0,.45);
      padding: 28px 26px;
    }
    .brand { display:flex; gap:10px; align-items:center; justify-content:center; margin-bottom:10px; }
    .brand i { font-size:22px; color:#c084fc; animation: pulse 1.6s infinite; }
    .brand span { font-weight:700; letter-spacing:.3px; }
    @keyframes pulse { 0%{transform:scale(1)} 50%{transform:scale(1.15)} 100%{transform:scale(1)} }

    .form-control {
      background: rgba(255,255,255,.06);
      border: 1px solid rgba(255,255,255,.12);
      color: #fff;
    }
    .form-control::placeholder { color:#c9c9c9; }
    .btn-primary {
      background: linear-gradient(90deg, #7e22ce, #a855f7);
      border: none;
    }
    .btn-primary:hover { filter: brightness(.95); }
    a.link { color:#c084fc; text-decoration:none; }
    a.link:hover { text-decoration:underline; }
    .toast-container { position: fixed; top: 18px; right: 18px; z-index: 9999; }
    .toast { background:#15151a; color:#fff; border:1px solid rgba(255,255,255,.12); }
  </style>
</head>
<body>
<canvas id="matrix"></canvas>

<div class="wrap">
  <div class="glass">
    <div class="brand">
      <i class="bi bi-stars"></i> <span>PHE Optimizer</span>
    </div>
    <h3 class="text-center mb-3">Login</h3>

    <?php if (!empty($erro)): ?>
      <div class="alert alert-danger py-2"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
      <div class="mb-2">
        <label class="form-label">E-mail</label>
        <input name="email" type="email" class="form-control" placeholder="email@exemplo.com" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Senha</label>
        <div class="input-group">
          <input name="senha" id="senha" type="password" class="form-control" placeholder="Sua senha" required>
          <span class="input-group-text" role="button" id="toggleSenha"><i class="bi bi-eye"></i></span>
        </div>
      </div>
      <button class="btn btn-primary w-100 mt-2">Entrar</button>
      <div class="text-center mt-3">
        <a class="link" href="cadastro.php">Não tem conta? Cadastre-se</a><br>
        <a class="link" href="esqueci_senha.php">Esqueceu a senha?</a>
      </div>
    </form>
  </div>
</div>

<!-- Toast de boas-vindas pós-cadastro -->
<div class="toast-container">
  <div id="welcomeToast" class="toast align-items-center" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="3500">
    <div class="d-flex">
      <div class="toast-body">
        Conta criada com sucesso! Faça login para continuar. 🎉
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Fechar"></button>
    </div>
  </div>
</div>

<script>
  // Matrix
  const canvas = document.getElementById("matrix"), ctx = canvas.getContext("2d");
  function size(){ canvas.width = innerWidth; canvas.height = innerHeight; }
  size(); addEventListener('resize', size);
  const letters="01", fontSize=14; let columns=Math.floor(canvas.width/fontSize);
  let drops = Array.from({length: columns}, () => 1);
  setInterval(() => {
    ctx.fillStyle="rgba(0,0,0,.06)"; ctx.fillRect(0,0,canvas.width,canvas.height);
    ctx.fillStyle="#a855f7"; ctx.font=fontSize+"px monospace";
    for (let i=0;i<drops.length;i++){
      const txt=letters[Math.floor(Math.random()*letters.length)];
      ctx.fillText(txt, i*fontSize, drops[i]*fontSize);
      if (drops[i]*fontSize>canvas.height && Math.random()>0.975) drops[i]=0;
      drops[i]++;
    }
  }, 33);

  // Mostrar/ocultar senha
  document.getElementById('toggleSenha').onclick = () => {
    const inp=document.getElementById('senha'), icon=toggleSenha.querySelector('i');
    inp.type = (inp.type==='password') ? 'text' : 'password';
    icon.classList.toggle('bi-eye'); icon.classList.toggle('bi-eye-slash');
  };

  // Toast de boas-vindas
  const welcome = <?= $welcome ? 'true' : 'false' ?>;
  if (welcome) {
    const t = new bootstrap.Toast(document.getElementById('welcomeToast'));
    t.show();
    // limpa o parâmetro da URL (UX)
    history.replaceState({}, '', 'login.php');
  }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
