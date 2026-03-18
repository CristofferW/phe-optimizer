<?php
require_once '../controller/session.php';
require_once '../model/Database.php';
exigirLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
  $pdo = Database::conectar();
  $id = $_POST['id'];
  $pdo->prepare("DELETE FROM sugestoes_likes WHERE sugestao_id = ?")->execute([$id]);
  $pdo->prepare("DELETE FROM sugestoes WHERE id = ?")->execute([$id]);
}

header('Location: ../admin.php');
exit;
