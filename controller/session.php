<?php
session_start();
function estaLogado() {
    return isset($_SESSION['usuario_id']);
}
function exigirLogin() {
    if (!estaLogado()) {
        header('Location: ../view/login.php');
        exit;
    }
}
function logout() {
    session_destroy();
}

if (!isset($_SESSION['tema'])) {
  $_SESSION['tema'] = 'escuro'; // padrão
}
