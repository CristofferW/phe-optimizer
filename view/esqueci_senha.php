<?php
require_once '../controller/session.php';
require_once '../model/Database.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $pdo = Database::conectar();
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->rowCount() > 0) {
        $token = bin2hex(random_bytes(16));
        $expira = date('Y-m-d H:i:s', time() + 3600);

        $pdo->prepare("UPDATE usuarios SET reset_token = ?, reset_expira = ? WHERE email = ?")
            ->execute([$token, $expira, $email]);

        // Novo link com domínio oficial
        $link = "https://pheoptimizertecn1.websiteseguro.com/view/nova_senha.php?token=$token";

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->SMTPAuth = true;
            $mail->Username   = 'pheoptimizer@gmail.com';
            $mail->Password   = 'fkoy bmwc mcsx egjf';
            $mail->SMTPSecure = 'tls';
            $mail->Host = 'smtp.gmail.com';
            $mail->Port = 587;

            $mail->setFrom('pheoptimizer@gmail.com', 'PHE Optimizer');
            $mail->addAddress($email);

            // >>> Corrigir caracteres e formatação
            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';
            // <<<

            $mail->isHTML(true);
            $mail->Subject = 'Recuperação de Senha - PHE Optimizer';
            $mail->Body = "
                <p>Olá,</p>
                <p>Você solicitou a recuperação de senha do <strong>PHE Optimizer</strong>. 🔒</p>
                <p>Clique no botão abaixo para redefinir sua senha:</p>
                <p>
                    <a href='$link' style='
                        display:inline-block;
                        background-color:#7e22ce;
                        color:white;
                        padding:10px 18px;
                        border-radius:6px;
                        text-decoration:none;
                        font-weight:bold;
                    '>Redefinir Senha</a>
                </p>
                <p>Este link é válido por <strong>1 hora</strong>.</p>
                <p>Atenciosamente,<br>Equipe PHE Optimizer.</p>
            ";
            $mail->AltBody = "Copie e cole o link no navegador para redefinir sua senha:\n$link";

            $mail->send();
            $mensagem = "Um link de recuperação foi enviado para seu e-mail.";
        } catch (Exception $e) {
            $mensagem = "Erro ao enviar e-mail: {$mail->ErrorInfo}";
        }
    } else {
        $mensagem = "E-mail não encontrado.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Esqueci a Senha</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    html, body {
      margin: 0;
      padding: 0;
      height: 100%;
      transition: background-color 0.3s;
      background-color: black;
    }

    .card {
      background-color: rgba(73, 71, 71, 0.75);
      color: white;
      border: none;
      backdrop-filter: blur(2px);
    }

    .form-control {
      background-color: rgba(255, 255, 255, 0.1);
      color: white;
    }

    .form-control::placeholder {
      color: #ccc;
    }

    .container {
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    a {
      color: #c084fc;
    }

    .btn-primary {
      background-color: #7e22ce;
      border: none;
    }

    .btn-primary:hover {
      background-color: #6b21a8;
    }
  </style>
</head>
<body>
<div class="container">
  <div class="col-md-5">
    <div class="card">
      <div class="card-body">
        <h3 class="text-center mb-4">Recuperar Senha</h3>
        <?php if ($mensagem): ?>
          <div class="alert alert-info mt-2"><?= $mensagem ?></div>
        <?php endif; ?>
        <form method="post">
          <input name="email" type="email" class="form-control mb-2" placeholder="Seu e-mail" required>
          <button class="btn btn-primary w-100">Enviar link de recuperação</button>
        </form>
        <p class="mt-3 text-center"><a href="login.php">Voltar ao login</a></p>
      </div>
    </div>
  </div>
</div>
</body>
</html>
