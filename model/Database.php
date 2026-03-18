<?php
class Database {
  public static function conectar() {
    $host = 'phebanco.mysql.dbaas.com.br';
    $dbname = 'phebanco';
    $user = 'phebanco';
    $pass = 'Cris972275Cw!';
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

    $opcoes = [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES $charset COLLATE utf8mb4_unicode_ci"
    ];

    try {
      $pdo = new PDO($dsn, $user, $pass, $opcoes);
      return $pdo;
    } catch (PDOException $e) {
      die('Erro na conexão: ' . $e->getMessage());
    }
  }
}
