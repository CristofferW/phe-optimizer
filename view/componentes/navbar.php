<?php
// throttle: roda no máximo 1x a cada 6h por sessão
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
if (!isset($_SESSION['last_cleanup']) || time() - ($_SESSION['last_cleanup'] ?? 0) > 21600) { // 21600s = 6h
  $_SESSION['last_cleanup'] = time();
  @include_once __DIR__ . '/../../limpar_temp_auto.php';
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <title>PHE Optimizer</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      padding-top: 70px;
      /* Evita sobreposição com a navbar fixa */
    }

    .navbar {
      background-color: #000;
      /* navbar preta */
      border-bottom: 2px solid #7e22ce;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
      font-weight: 500;
    }

    .navbar-brand span {
      font-family: "Segoe UI", sans-serif;
      font-weight: 600;
      letter-spacing: 0.4px;
      color: #fff !important;
    }

    .navbar .icon-pulse {
      color: #c084fc;
      font-size: 1.4rem;
      /* ícone mais chamativo */
      animation: pulse 1.3s infinite;
    }

    @keyframes pulse {
      0% {
        transform: scale(1);
        opacity: 1;
      }

      50% {
        transform: scale(1.3);
        opacity: 0.7;
      }

      100% {
        transform: scale(1);
        opacity: 1;
      }
    }

    .navbar-text {
      color: #fff;
    }

    .btn-outline-purple {
      border: 1px solid #7e22ce;
      color: #7e22ce;
      background-color: transparent;
      transition: 0.3s;
    }

    .btn-outline-purple:hover {
      background-color: #7e22ce;
      color: #fff;
    }

    .btn-purple {
      background-color: #7e22ce;
      color: white;
      border: none;
    }

    .btn-purple:hover {
      background-color: #6b21a8;
    }
  </style>
</head>

<body>

  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
        <i class="bi bi-lightning-charge-fill icon-pulse me-2"></i>
        <span>PHE Optimizer</span>
      </a>

      <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="navbarContent">
        <span class="navbar-text me-3">
          Olá, <?= htmlspecialchars($_SESSION['usuario_nome'] ?? 'Usuário') ?>
        </span>
        <a href="sugestoes.php" class="btn btn-outline-purple btn-sm me-2">Sugestões</a>
        <a href="perfil.php" class="btn btn-outline-purple btn-sm me-2">Perfil</a>
        <a href="../controller/logout.php" class="btn btn-outline-purple btn-sm">Sair</a>
      </div>
    </div>
  </nav>


</body>

</html>