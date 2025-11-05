<?php
class Order {
  private PDO $db;
  public function __construct(PDO $db) { $this->db = $db; }

  /** Tạo đơn từ giỏ hàng của user, trả về order_id */
  public function createFromCart(int $userId): int {
    // Lấy items trong giỏ
    $st = $this->db->prepare(
      "SELECT c.product_id, c.quantity, p.price
         FROM carts c
         JOIN products p ON p.id = c.product_id
        WHERE c.user_id=?"
    );
    $st->execute([$userId]);
    $items = $st->fetchAll(PDO::FETCH_ASSOC);
    if (!$items) throw new RuntimeException('Giỏ hàng trống');

    // Tính tổng
    $total = 0.0;
    foreach ($items as $it) $total += (float)$it['price'] * (int)$it['quantity'];

    // Lấy địa chỉ giao hàng (nếu có)
    $addr = null;
    $u = $this->db->prepare("SELECT address FROM users WHERE id=?");
    $u->execute([$userId]);
    if ($row = $u->fetch(PDO::FETCH_ASSOC)) $addr = $row['address'];

    // Giao dịch
    $this->db->beginTransaction();
    try {
      // Tạo orders (order_date, total_amount)
      $ins = $this->db->prepare(
        "INSERT INTO orders(user_id, order_date, status, total_amount, shipping_address)
         VALUES(?, NOW(), 'pending', ?, ?)"
      );
      $ins->execute([$userId, $total, $addr]);
      $orderId = (int)$this->db->lastInsertId();

      // Thêm order_items
      $insItem = $this->db->prepare(
        "INSERT INTO order_items(order_id, product_id, quantity, price)
         VALUES(?,?,?,?)"
      );
      foreach ($items as $it) {
        $insItem->execute([$orderId, (int)$it['product_id'], (int)$it['quantity'], (float)$it['price']]);
      }

      // Xoá giỏ
      $this->db->prepare("DELETE FROM carts WHERE user_id=?")->execute([$userId]);

      $this->db->commit();
      return $orderId;
    } catch (Throwable $e) {
      $this->db->rollBack();
      throw $e;
    }
  }

  /** Danh sách đơn của user (dùng order_date/total_amount) */
  public function getByUser(int $userId): array {
    $st = $this->db->prepare(
      "SELECT id, order_date, status, total_amount
         FROM orders
        WHERE user_id=?
        ORDER BY order_date DESC"
    );
    $st->execute([$userId]);
    return $st->fetchAll(PDO::FETCH_ASSOC);
  }

  /** Items của 1 đơn */
  public function items(int $orderId): array {
    $st = $this->db->prepare(
      "SELECT oi.product_id, oi.quantity, oi.price, p.name
         FROM order_items oi
         JOIN products p ON p.id=oi.product_id
        WHERE oi.order_id=?"
    );
    $st->execute([$orderId]);
    return $st->fetchAll(PDO::FETCH_ASSOC);
  }

  /** Lấy 1 đơn thuộc về user */
  public function findByIdForUser(int $orderId, int $userId): ?array {
    $st = $this->db->prepare("SELECT * FROM orders WHERE id=? AND user_id=?");
    $st->execute([$orderId,$userId]);
    $row = $st->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
  }
  
  /** Lấy tất cả đơn hàng cho admin */
  public function all(): array {
    return $this->db->query(
      "SELECT o.*, u.username, u.email 
       FROM orders o 
       JOIN users u ON u.id = o.user_id 
       ORDER BY o.order_date DESC"
    )->fetchAll(PDO::FETCH_ASSOC);
  }

  /** Cập nhật trạng thái đơn hàng */
  public function updateStatus(int $orderId, string $status): bool {
    $validStatuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
    if (!in_array($status, $validStatuses)) {
      throw new RuntimeException('Trạng thái không hợp lệ');
    }
    
    $st = $this->db->prepare("UPDATE orders SET status = ? WHERE id = ?");
    return $st->execute([$status, $orderId]);
  }

  /** Lấy thống kê doanh thu theo ngày */
  public function getRevenueStats(string $startDate, string $endDate): array {
    $st = $this->db->prepare(
      "SELECT DATE(order_date) as date,
              COUNT(DISTINCT id) as num_orders,
              SUM(total_amount) as revenue
       FROM orders 
       WHERE order_date BETWEEN ? AND ?
       GROUP BY DATE(order_date)
       ORDER BY date DESC"
    );
    $st->execute([$startDate, $endDate]);
    return $st->fetchAll(PDO::FETCH_ASSOC);
  }
}
