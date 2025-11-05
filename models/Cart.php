<?php
class Cart
{
    private PDO $db;
    private ?int $userId;

    public function __construct(PDO $db, ?int $userId = null)
    {
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
        $this->db = $db;
        // Nếu không truyền userId, lấy từ session đăng nhập (nếu có)
        $this->userId = $userId ?? ($_SESSION['user']['id'] ?? $_SESSION['user_id'] ?? null);

        // Session cart: [productId => qty]
        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    /** Kiểm tra số lượng tồn kho của sản phẩm */
    public function checkStock(int $productId, int $qty): bool {
        $stmt = $this->db->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $stock = (int)($stmt->fetch(PDO::FETCH_COLUMN) ?? 0);
        return $stock >= $qty;
    }

    /** Thêm sản phẩm vào giỏ (tăng số lượng nếu đã có) */
    public function add(int $productId, int $qty = 1): bool
    {
        if ($qty <= 0) $qty = 1;

        // Kiểm tra tồn kho trước khi thêm vào giỏ
        if (!$this->checkStock($productId, $qty)) {
            return false;
        }

        if ($this->userId) {
            // carts(id, user_id, product_id, quantity)
            // MariaDB/MySQL không có UPSERT chuẩn cũ -> dùng INSERT ON DUPLICATE KEY nếu bạn có unique(user_id,product_id)
            // Nếu chưa có unique, ta làm thủ công:
            $sel = $this->db->prepare("SELECT quantity FROM carts WHERE user_id=? AND product_id=?");
            $sel->execute([$this->userId, $productId]);
            $row = $sel->fetch();

            if ($row) {
                $newQty = (int)$row['quantity'] + $qty;
                if (!$this->checkStock($productId, $newQty)) {
                    return false;
                }
                $upd = $this->db->prepare("UPDATE carts SET quantity=? WHERE user_id=? AND product_id=?");
                $upd->execute([$newQty, $this->userId, $productId]);
            } else {
                $ins = $this->db->prepare("INSERT INTO carts(user_id, product_id, quantity) VALUES(?,?,?)");
                $ins->execute([$this->userId, $productId, $qty]);
            }
        } else {
            $currentQty = $_SESSION['cart'][$productId] ?? 0;
            $newQty = $currentQty + $qty;
            if (!$this->checkStock($productId, $newQty)) {
                return false;
            }
            $_SESSION['cart'][$productId] = $newQty;
        }
        return true;
    }

    /** Cập nhật số lượng; qty<=0 nghĩa là xoá */
    public function updateQty(int $productId, int $qty)
    {
        if ($qty <= 0) { $this->remove($productId); return; }

        if ($this->userId) {
            $upd = $this->db->prepare("UPDATE carts SET quantity=? WHERE user_id=? AND product_id=?");
            $upd->execute([$qty, $this->userId, $productId]);
        } else {
            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId] = $qty;
            }
        }
    }

    /** Xoá 1 sản phẩm khỏi giỏ */
    public function remove(int $productId): void
    {
        if ($this->userId) {
            $del = $this->db->prepare("DELETE FROM carts WHERE user_id=? AND product_id=?");
            $del->execute([$this->userId, $productId]);
        } else {
            unset($_SESSION['cart'][$productId]);
        }
    }

    /**
     * Danh sách item kèm thông tin sản phẩm từ DB:
     * - id (product id), name, price, image_url, qty
     */
    public function items(): array
    {
        if ($this->userId) {
            $sql = "SELECT p.id, p.name, p.price, p.image_url,
                           c.quantity AS qty
                    FROM carts c
                    JOIN products p ON p.id = c.product_id
                    WHERE c.user_id = ?
                    ORDER BY p.id DESC";
            $st = $this->db->prepare($sql);
            $st->execute([$this->userId]);
            return $st->fetchAll() ?: [];
        }

        // Giỏ session
        $ids = array_keys($_SESSION['cart']);
        if (!$ids) return [];

        $in  = implode(',', array_fill(0, count($ids), '?'));
        $st  = $this->db->prepare("SELECT id, name, price, image_url FROM products WHERE id IN ($in)");
        $st->execute($ids);
        $map = [];
        foreach ($st->fetchAll() as $p) $map[$p['id']] = $p;

        $rows = [];
        foreach ($_SESSION['cart'] as $pid => $qty) {
            if (isset($map[$pid])) {
                $rows[] = [
                    'id'        => (int)$pid,
                    'name'      => $map[$pid]['name'],
                    'price'     => (float)$map[$pid]['price'],
                    'image_url' => $map[$pid]['image_url'],
                    'qty'       => (int)$qty,
                ];
            }
        }
        return $rows;
    }

    /** Tổng tiền = sum(qty * price) */
    public function total(): float
    {
        $sum = 0.0;
        foreach ($this->items() as $it) {
            $sum += (float)$it['price'] * (int)$it['qty'];
        }
        return $sum;
    }

    /** Xoá sạch giỏ */
    public function clear(): void
    {
        if ($this->userId) {
            $del = $this->db->prepare("DELETE FROM carts WHERE user_id=?");
            $del->execute([$this->userId]);
        } else {
            $_SESSION['cart'] = [];
        }
    }
}
