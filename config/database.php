<?php
class Database {
  private string $host = "localhost";
  private string $db   = "ecommerce_db";   // đổi theo máy bạn
  private string $user = "root";
  private string $pass = "";
  public ?PDO $conn = null;

  public function getConnection(): PDO {
    if ($this->conn) return $this->conn;
    try {
      $dsn = "mysql:host={$this->host};dbname={$this->db};charset=utf8mb4";
      $opt = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::MYSQL_ATTR_FOUND_ROWS   => true
      ];
      $this->conn = new PDO($dsn, $this->user, $this->pass, $opt);
      return $this->conn;
    } catch (PDOException $e) {
      die('Lỗi kết nối database: ' . $e->getMessage());
    }
  }
}
