<?php
class ProductController {
  private PDO $db;
  
  public function __construct(PDO $db) {
    $this->db = $db;
  }
  public function home(){
    $m = new Product($this->db);
    $products = $m->all();
    $db = $this->db; // Make database connection available to view
    include __DIR__.'/../views/home.php';
  }
  public function list(){
    $category_id = (int)($_GET['category'] ?? 0);
    $m = new Product($this->db);
    $products = $m->all($category_id);
    include __DIR__.'/../views/products/list.php';
  }
  public function detail(){
    $id = (int)($_GET['id'] ?? 0);
    
    // Lấy thông tin sản phẩm với category và số lượng thực tế trong kho
    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON c.id = p.category_id 
            WHERE p.id = ?";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
      header("HTTP/1.0 404 Not Found");
      echo "Không tìm thấy sản phẩm";
      exit;
    }

    // Lấy đánh giá
    $rm = new Review($this->db);
    $reviews = $rm->forProduct($id);
    
    include __DIR__.'/../views/products/detail.php';
  }
  public function search(){
    $q = trim((string)($_GET['q'] ?? ''));
    $db = $this->db;
    // Server-side validation per requirements:
    // 1) Empty query -> show message
    // 2) Disallow negative numbers (e.g. -234)
    // 3) Disallow special characters
    if ($q === '') {
      if (session_status() === PHP_SESSION_NONE) session_start();
      $_SESSION['flash'][] = ['type' => 'error', 'text' => 'Từ khóa tìm kiếm không được bỏ trống'];
      $products = (new Product($this->db))->all();
      include __DIR__.'/../views/products/list.php';
      return;
    }

    // Negative numbers anywhere in the query are not allowed
    if (preg_match('/-\d+/', $q)) {
      if (session_status() === PHP_SESSION_NONE) session_start();
      $_SESSION['flash'][] = ['type' => 'error', 'text' => 'Từ khóa không được chứa số âm'];
      $products = [];
      include __DIR__.'/../views/products/list.php';
      return;
    }

    // Disallow special characters: allow letters, numbers and spaces (unicode)
    if (preg_match('/[^\p{L}\p{N}\s]/u', $q)) {
      if (session_status() === PHP_SESSION_NONE) session_start();
      $_SESSION['flash'][] = ['type' => 'error', 'text' => 'Từ khóa không được chứa kí tự đặc biệt'];
      $products = [];
      include __DIR__.'/../views/products/list.php';
      return;
    }

    // NOTE: Numeric queries are treated as ordinary search terms (no redirect to detail)

    // NOTE: Removed exact-name redirect to product detail so queries like "casio"
    // will return all products whose name contains "casio" instead of redirecting.

    // Fallback: search by name LIKE
    $like = '%' . str_replace(' ', '%', $q) . '%';
    $sql = "SELECT p.*, p.image_url AS image, c.name AS category_name
            FROM products p LEFT JOIN categories c ON c.id=p.category_id
            WHERE p.name LIKE ? OR p.description LIKE ?
            ORDER BY p.id DESC";
    $stmt = $db->prepare($sql);
    $stmt->execute([$like, $like]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // If any products found, add a success flash message
    if (!empty($products)) {
      if (session_status() === PHP_SESSION_NONE) session_start();
      $_SESSION['flash'][] = ['type' => 'success', 'text' => 'TÌm kiếm thành công'];
    } else {
      // Valid search executed but no matching products
      if (session_status() === PHP_SESSION_NONE) session_start();
      $_SESSION['flash'][] = ['type' => 'info', 'text' => 'Không tìm thấy sản phẩm phù hợp từ khóa'];
    }
    // Pass query to view for display
    $searchQuery = htmlspecialchars($q);
    include __DIR__.'/../views/products/list.php';
  }

  // Live suggestions for search (AJAX)
  public function suggest() {
    $q = trim((string)($_GET['q'] ?? ''));
    header('Content-Type: application/json; charset=UTF-8');
    if ($q === '') { echo json_encode([]); exit; }

    $db = $this->db;
    $like = '%' . str_replace(' ', '%', $q) . '%';
    $st = $db->prepare("SELECT id, name, image_url FROM products WHERE name LIKE ? ORDER BY id DESC LIMIT 8");
    $st->execute([$like]);
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);

    // Map to minimal fields for frontend
    $out = array_map(function($r){ return [ 'id'=>(int)$r['id'], 'name'=>$r['name'], 'image'=>$r['image_url'] ?? '' ]; }, $rows);
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
    exit;
  }

  public function addReview() {
    header('Content-Type: application/json');
    
    try {
      if (!isset($_SESSION['user_id'])) {
        throw new Exception('Bạn cần đăng nhập để đánh giá sản phẩm');
      }
      
      $user_id = (int)$_SESSION['user_id'];
      $product_id = (int)$_POST['product_id'];
      $comment = trim($_POST['comment'] ?? '');
      $rating = (int)($_POST['rating'] ?? 5);

      if (empty($comment)) {
        throw new Exception('Vui lòng nhập nội dung đánh giá');
      }
      if ($rating < 1 || $rating > 5) {
        throw new Exception('Đánh giá phải từ 1 đến 5 sao');
      }

      // Get user's name (use full_name column if available)
      $stmt = $this->db->prepare("SELECT full_name, username FROM users WHERE id = ?");
      $stmt->execute([$user_id]);
      $user = $stmt->fetch(PDO::FETCH_ASSOC);

      if (!$user) {
        throw new Exception('Người dùng không tồn tại');
      }
      $user_name = $user['full_name'] ?: $user['username'];

      // Use Review model for insertion and validation
      $rm = new Review($this->db);
      $rm->add($product_id, $user_id, $rating, $comment);

      echo json_encode([
        'success' => true,
        'message' => 'Cảm ơn bạn đã đánh giá sản phẩm!',
        'user_name' => htmlspecialchars($user_name),
        'comment' => htmlspecialchars($comment),
        'created_at' => date('d/m/Y H:i:s')
      ]);

    } catch (Exception $e) {
      if ($this->db->inTransaction()) {
        $this->db->rollBack();
      }
      http_response_code(400);
      echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
      ]);
    }
    exit;
  }
}
