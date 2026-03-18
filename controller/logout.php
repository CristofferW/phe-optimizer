<?php
require_once 'session.php';
logout();
header('Location: ../view/login.php');
exit;