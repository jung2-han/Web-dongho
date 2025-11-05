<?php
class Product {
  private PDO $db;
  
  public function __construct(PDO $db) {
    $this->db = $db;
  }

  public function all(int $category_id = 0): array {
    if ($category_id > 0) {
      $sql = "SELECT p.*, p.image_url AS image, c.name AS category_name
              FROM products p 
              LEFT JOIN categories c ON c.id=p.category_id
              WHERE p.category_id = ?
              ORDER BY p.id DESC";
      $stmt = $this->db->prepare($sql);
      $stmt->execute([$category_id]);
      return $stmt->fetchAll();
    } else {
      $sql = "SELECT p.*, p.image_url AS image, c.name AS category_name
              FROM products p 
              LEFT JOIN categories c ON c.id=p.category_id
              ORDER BY p.id DESC";
      return $this->db->query($sql)->fetchAll();
    }
  }
  public function find(int $id): ?array {
    $st=$this->db->prepare("SELECT p.*, p.image_url AS image FROM products p WHERE p.id=?");
    $st->execute([$id]); $row = $st->fetch(PDO::FETCH_ASSOC); return $row ?: null;
  }
  public function save(array $d): int {
    if (!empty($d['id'])) {
      if (isset($d['image'])) {
        $st=$this->db->prepare("UPDATE products SET name=?,description=?,price=?,stock=?,image_url=?,category_id=? WHERE id=?");
        $st->execute([$d['name'],$d['description'],$d['price'],$d['stock'],$d['image'],$d['category_id'],$d['id']]);
      } else {
        $st=$this->db->prepare("UPDATE products SET name=?,description=?,price=?,stock=?,category_id=? WHERE id=?");
        $st->execute([$d['name'],$d['description'],$d['price'],$d['stock'],$d['category_id'],$d['id']]);
      }
      return $d['id'];
    } else {
      $st=$this->db->prepare("INSERT INTO products(name,description,price,stock,image_url,category_id) VALUES(?,?,?,?,?,?)");
      $st->execute([$d['name'],$d['description'],$d['price'],$d['stock'],$d['image'],$d['category_id']]);
      return (int)$this->db->lastInsertId();
    }
  }
  public function delete(int $id): void {
    $this->db->prepare("DELETE FROM products WHERE id=?")->execute([$id]);
  }
}
