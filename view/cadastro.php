<?php
require_once '../controller/AuthController.php';
require_once '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Processa cadastro pelo seu controller
list($erro, $sucesso, $emailNovo, $nomeNovo) = AuthController::cadastro();

/**
 * Se deu certo, envia e-mail de boas-vindas (best-effort) e redireciona
 * direto para o login com um flag de boas-vindas (?welcome=1).
 */
if ($sucesso && $emailNovo) {
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->SMTPAuth   = true;
        $mail->Username   = 'pheoptimizer@gmail.com';
        $mail->Password   = 'fkoy bmwc mcsx egjf'; // sugestão: use variável de ambiente
        $mail->SMTPSecure = 'tls';
        $mail->Host       = 'smtp.gmail.com';
        $mail->Port       = 587;

        $mail->setFrom('pheoptimizer@gmail.com', 'PHE Optimizer - Suporte');
        $mail->addAddress($emailNovo, $nomeNovo);
        $mail->isHTML(true);
        $mail->Subject = 'Bem-vindo ao PHE Optimizer';
        $mail->Body    = "Olá <b>$nomeNovo</b>,<br><br>
                          Seja bem-vindo ao <b>PHE Optimizer</b>! 🎉<br>
                          Agora você já pode acessar sua conta e explorar todas as funcionalidades.<br><br>
                          <a href='login.php'>Clique aqui para entrar</a>.<br><br>
                          Atenciosamente,<br>
                          Equipe PHE Optimizer.";
        $mail->AltBody = "Olá $nomeNovo, bem-vindo ao PHE Optimizer! Acesse: login.php";
        $mail->send();
    } catch (Exception $e) {
        // não bloqueia o cadastro
    }

    // redireciona pro login com mensagem de boas-vindas
    header('Location: login.php?welcome=1');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastro – PHE Optimizer</title>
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

    .form-control, .form-select {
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

    .input-group-text { background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12); color:#ddd; }
    .terms-line { font-size:.9rem; color:#ddd; }
    .modal-content {
      background:#15151a; color:#fff; border:1px solid rgba(255,255,255,.08);
    }
    .modal-header { border-bottom:1px solid rgba(255,255,255,.08); }
    .modal-footer { border-top:1px solid rgba(255,255,255,.08); }
    .badge-soft { background: rgba(192,132,252,.15); color:#e9d5ff; border: 1px solid rgba(192,132,252,.25); }
  </style>
</head>
<body>
<canvas id="matrix"></canvas>

<div class="wrap">
  <div class="glass">
    <div class="brand">
      <i class="bi bi-stars"></i> <span>PHE Optimizer</span>
    </div>
    <h3 class="text-center mb-3">Criar conta</h3>

    <?php if (!empty($erro)): ?>
      <div class="alert alert-danger py-2"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
      <div class="mb-2">
        <label class="form-label">Nome completo</label>
        <input type="text" name="nome" class="form-control" placeholder="Ex.: Ana Ferreira" required>
      </div>

      <div class="mb-2">
        <label class="form-label">E-mail</label>
        <input type="email" name="email" class="form-control" placeholder="email@exemplo.com" required>
      </div>

      <div class="mb-2">
        <label class="form-label">Senha</label>
        <div class="input-group">
          <input type="password" name="senha" class="form-control" placeholder="Mínimo 6 caracteres" minlength="6" required id="senha">
          <span class="input-group-text" role="button" id="toggleSenha"><i class="bi bi-eye"></i></span>
        </div>
      </div>

      <div class="mb-2">
        <label class="form-label">Confirmar senha</label>
        <div class="input-group">
          <input type="password" name="confirma_senha" class="form-control" placeholder="Repita a senha" required id="confirma">
          <span class="input-group-text" role="button" id="toggleConfirma"><i class="bi bi-eye"></i></span>
        </div>
      </div>

      <div class="form-check terms-line my-2">
        <input class="form-check-input" type="checkbox" value="1" id="termosCheck" required>
        <label class="form-check-label" for="termosCheck">
          Li e aceito os <a href="#" class="link" data-bs-toggle="modal" data-bs-target="#termosModal">Termos de Uso</a>.
        </label>
      </div>

      <button type="submit" class="btn btn-primary w-100 mt-2">Cadastrar</button>

      <div class="text-center mt-3">
        <span class="badge badge-soft">Já tem conta?</span>
        <a class="link ms-1" href="login.php">Entrar</a>
      </div>
    </form>
  </div>
</div>

<!-- Modal Termos -->
<div class="modal fade" id="termosModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-shield-check me-2"></i>Termos de Uso – PHE Optimizer</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body">
        <p><strong>1. Finalidade:</strong> O PHE Optimizer gera scripts (.bat) para ajustar configurações do Windows visando desempenho e conveniência.</p>
        <p><strong>2. Responsabilidade:</strong> Você é responsável por executar scripts apenas se concordar com as ações descritas. Recomendamos criar um Ponto de Restauração antes de mudanças profundas.</p>
        <p><strong>3. Segurança:</strong> Baixe scripts somente pelo PHE Optimizer. Não execute arquivos de fontes desconhecidas.</p>
        <p><strong>4. Permissões:</strong> Algumas ações exigem privilégios de Administrador. Execute como “<em>Executar como administrador</em>”.</p>
        <p><strong>5. Reversão:</strong> Quando disponível, geramos scripts de reversão. Nem toda ação possui reversão automática; leia a descrição antes.</p>
        <p><strong>6. Dados:</strong> O PHE Optimizer não altera documentos pessoais. Pode alterar programas/serviços/planos de energia.</p>
        <p><strong>7. Suporte:</strong> Em caso de dúvida, consulte os tutoriais (Ponto de Restauração, Execução de Scripts) no menu.</p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline-light" data-bs-dismiss="modal">Fechar</button>
        <button class="btn btn-primary" data-bs-dismiss="modal">Estou ciente</button>
      </div>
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

  // Mostrar/ocultar senhas
  function toggle(id, btn){
    const inp=document.getElementById(id), icon=btn.querySelector('i');
    inp.type = (inp.type==='password') ? 'text' : 'password';
    icon.classList.toggle('bi-eye'); icon.classList.toggle('bi-eye-slash');
  }
  document.getElementById('toggleSenha').onclick = () => toggle('senha', document.getElementById('toggleSenha'));
  document.getElementById('toggleConfirma').onclick = () => toggle('confirma', document.getElementById('toggleConfirma'));

  // Impede submit se termos não marcados (só UX – servidor já valida)
  document.querySelector('form').addEventListener('submit', (e) => {
    const ok = document.getElementById('termosCheck').checked;
    if (!ok) {
      e.preventDefault();
      const m = new bootstrap.Modal(document.getElementById('termosModal'));
      m.show();
    }
  });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
