<?php
require_once '../model/Database.php';
session_start();

$erro = '';
$sucesso = '';
$token = $_GET['token'] ?? '';

if (!$token) {
    $erro = "Token não fornecido.";
} else {
    $pdo = Database::conectar();
    $stmt = $pdo->prepare("SELECT id, reset_expira FROM usuarios WHERE reset_token = ?");
    $stmt->execute([$token]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        $erro = "Token inválido.";
    } elseif (strtotime($usuario['reset_expira']) < time()) {
        $erro = "O link expirou. Solicite uma nova recuperação.";
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $senha = $_POST['senha'] ?? '';
        $confirma = $_POST['confirma'] ?? '';

        if (strlen($senha) < 6) {
            $erro = "Senha muito curta (mínimo 6 caracteres).";
        } elseif ($senha !== $confirma) {
            $erro = "Senhas não coincidem.";
        } else {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE usuarios SET senha = ?, reset_token = NULL, reset_expira = NULL WHERE id = ?")
                ->execute([$hash, $usuario['id']]);
            $sucesso = "Senha redefinida com sucesso! <a href='login.php'>Entrar</a>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Redefinir Senha</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
html, body {
    margin: 0;
    padding: 0;
    height: 100%;
    background-color: #0d0d0d;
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
                <h3 class="text-center mb-4">Redefinir Senha</h3>
                <?php if ($erro): ?>
                    <div class="alert alert-danger"><?= $erro ?></div>
                <?php endif; ?>
                <?php if ($sucesso): ?>
                    <div class="alert alert-success"><?= $sucesso ?></div>
                <?php endif; ?>
                <?php if (isset($usuario) && $usuario && strtotime($usuario['reset_expira']) >= time() && !$sucesso): ?>
                    <form method="post">
                        <input name="senha" type="password" class="form-control mb-2" placeholder="Nova senha" required>
                        <input name="confirma" type="password" class="form-control mb-2" placeholder="Confirmar senha" required>
                        <button class="btn btn-primary w-100">Redefinir Senha</button>
                    </form>
                <?php endif; ?>
                <p class="mt-3 text-center"><a href="login.php">Voltar ao login</a></p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
