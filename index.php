<?php
require_once 'controller/session.php';
if (estaLogado()) {
    header('Location: view/dashboard.php');
} else {
    header('Location: view/login.php');
}
exit;