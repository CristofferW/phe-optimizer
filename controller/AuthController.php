<?php
require_once __DIR__ . '/../model/User.php';
require_once __DIR__ . '/session.php';

class AuthController {

    public static function login() {
        if (estaLogado()) {
            header('Location: ../view/dashboard.php');
            exit;
        }

        $erro = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $senha = $_POST['senha'] ?? '';
            $usuarioId = User::login($email, $senha);
            if ($usuarioId) {
                $_SESSION['usuario_id'] = $usuarioId;
                header('Location: ../view/dashboard.php');
                exit;
            } else {
                $erro = 'E-mail ou senha incorretos.';
            }
        }
        return $erro;
    }

    public static function cadastro() {
        if (estaLogado()) {
            header('Location: ../view/dashboard.php');
            exit;
        }

        $erro = '';
        $sucesso = '';
        $emailNovo = null;
        $nomeNovo = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = $_POST['nome'] ?? '';
            $email = $_POST['email'] ?? '';
            $senha = $_POST['senha'] ?? '';
            $confirma = $_POST['confirma_senha'] ?? '';

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erro = 'E-mail inválido.';
            } elseif (strlen($senha) < 6) {
                $erro = 'Senha muito curta.';
            } elseif ($senha !== $confirma) {
                $erro = 'Senhas não coincidem.';
            } elseif (User::buscar($email)) {
                $erro = 'E-mail já cadastrado.';
            } elseif (User::criar($email, $senha, $nome)) {
                $sucesso = 'Cadastro realizado com sucesso!';
                $emailNovo = $email;
                $nomeNovo = $nome;
            } else {
                $erro = 'Erro ao cadastrar.';
            }
        }

        return [$erro, $sucesso, $emailNovo, $nomeNovo];
    }
}
