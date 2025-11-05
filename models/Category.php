<?php
class Category {
  public function __construct(private PDO $db) {}
  
  public function all(): array { 
    try {
      return $this->db->query("SELECT * FROM categories ORDER BY name")->fetchAll(); 
    } catch (PDOException $e) {
      die('Lỗi truy vấn danh mục: ' . $e->getMessage());
    }
  }

  public function find(int $id): ?array {
    try {
      $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = ?");
      $stmt->execute([$id]);
      return $stmt->fetch() ?: null;
    } catch (PDOException $e) {
      die('Lỗi tìm danh mục: ' . $e->getMessage());
    }
  }

  public function save(array $d): int {
    try {
      // Validate input
      if (empty($d['name'])) {
        throw new Exception('Tên danh mục không được để trống');
      }

      $this->db->beginTransaction();
      if (!empty($d['id'])) {
        // Check if category exists
        $stmt = $this->db->prepare("SELECT id FROM categories WHERE id = ?");
        $stmt->execute([$d['id']]);
        if (!$stmt->fetch()) {
          throw new Exception('Không tìm thấy danh mục');
        }

        $stmt = $this->db->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
        $stmt->execute([$d['name'], $d['description'] ?? '', $d['id']]);
        
        if (!$stmt->rowCount()) {
          throw new Exception('Không có thay đổi');
        }
        
        $this->db->commit();
        return $d['id'];
      } else {
        // Check for duplicate name
        $stmt = $this->db->prepare("SELECT id FROM categories WHERE name = ?");
        $stmt->execute([$d['name']]);
        if ($stmt->fetch()) {
          throw new Exception('Tên danh mục đã tồn tại');
        }

        $stmt = $this->db->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        $stmt->execute([$d['name'], $d['description'] ?? '']);
        
        $id = (int)$this->db->lastInsertId();
        $this->db->commit();
        return $id;
      }
    } catch (Exception $e) {
      $this->db->rollBack();
      throw $e;
    }
  }

  public function delete(int $id): void { 
    try {
      $this->db->beginTransaction();

      // Check if category exists
      $stmt = $this->db->prepare("SELECT id FROM categories WHERE id = ?");
      $stmt->execute([$id]);
      if (!$stmt->fetch()) {
        throw new Exception('Không tìm thấy danh mục');
      }

      // Check if category has products
      $stmt = $this->db->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
      $stmt->execute([$id]);
      if ($stmt->fetchColumn() > 0) {
        throw new Exception('Không thể xóa: Danh mục đang có sản phẩm');
      }

      $stmt = $this->db->prepare("DELETE FROM categories WHERE id = ?");
      $stmt->execute([$id]);

      if (!$stmt->rowCount()) {
        throw new Exception('Không thể xóa danh mục');
      }

      $this->db->commit();
    } catch (Exception $e) {
      $this->db->rollBack();
      throw $e;
    }
  }
}
