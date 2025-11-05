<?php
class Review {
  public function __construct(private PDO $db) {}
  public function forProduct(int $pid): array {
    $st=$this->db->prepare(
      "SELECT r.id, r.product_id, r.user_id, r.rating, r.comment, r.created_at,
              COALESCE(u.full_name, u.username) AS user_name
       FROM reviews r
       JOIN users u ON u.id = r.user_id
       WHERE r.product_id = ?
       ORDER BY r.id DESC"
    );
    $st->execute([$pid]);
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);
    // Format created_at for display consistency
    foreach ($rows as &$row) {
      if (!empty($row['created_at'])) {
        $row['created_at'] = date('d/m/Y H:i:s', strtotime($row['created_at']));
      }
    }
    return $rows;
  }
  public function add(int $pid, int $uid, int $rating, string $comment): void {
    try {
      $this->db->beginTransaction();
      
      // Check if user exists
      $userCheck = $this->db->prepare("SELECT id, full_name, username FROM users WHERE id = ?");
      $userCheck->execute([$uid]);
      $user = $userCheck->fetch();
      if (!$user) {
        throw new Exception("Người dùng không tồn tại");
      }
      
      // Check if product exists
      $productCheck = $this->db->prepare("SELECT id FROM products WHERE id = ?");
      $productCheck->execute([$pid]);
      if (!$productCheck->fetch()) {
        throw new Exception("Sản phẩm không tồn tại");
      }
      
      // Check for existing review
      $existingCheck = $this->db->prepare("SELECT id FROM reviews WHERE user_id = ? AND product_id = ?");
      $existingCheck->execute([$uid, $pid]);
      if ($existingCheck->fetch()) {
        throw new Exception("Bạn đã đánh giá sản phẩm này rồi");
      }
      
      $comment = trim($comment);
      if (empty($comment)) {
        throw new Exception("Nội dung đánh giá không được để trống");
      }
      
      // Insert the review with current timestamp
            $st = $this->db->prepare("INSERT INTO reviews(product_id, user_id, rating, comment, created_at) VALUES(?, ?, ?, ?, NOW())");
      if (!$st->execute([$pid, $uid, $rating, $comment])) {
        throw new Exception("Không thể thêm đánh giá");
      }
      
      $this->db->commit();
    } catch (Exception $e) {
      if ($this->db->inTransaction()) {
        $this->db->rollBack();
      }
      throw $e;
    }
  }
  public function delete(int $id): void {
    $this->db->prepare("DELETE FROM reviews WHERE id=?")->execute([$id]);
  }
  
  public function deleteMultiple(array $ids): void {
    if (empty($ids)) return;
    
    $placeholders = str_repeat('?,', count($ids) - 1) . '?';
    $stmt = $this->db->prepare("DELETE FROM reviews WHERE id IN ($placeholders)");
    $stmt->execute($ids);
  }
}
