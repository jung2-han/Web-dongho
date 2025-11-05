<?php
class OrderController {
  private PDO $db;
  public function __construct(PDO $db) { $this->db = $db; }

  private function needLogin(): void {
    if (empty($_SESSION['user'])) {
      header('Location: ' . (($_SESSION['BASE_URL'] ?? '') . '/?r=login'));
      exit;
    }
  }

  public function index(): void {
    $this->needLogin();
    $M = new Order($this->db);

    if (isset($_GET['view'])) {
  $orderId = (int)$_GET['view'];
  $order   = $M->findByIdForUser($orderId, $_SESSION['user']['id']);
  $items   = $M->items($orderId);

  $file = VIEW_PATH . 'orders/show.php';
  if (!file_exists($file)) {
    $file = VIEW_PATH . 'orders/detail.php'; // dùng file bạn đã có
  }
  if (!file_exists($file)) {
    die("MISSING VIEW: $file");
  }
  include $file;
  return;
}

    $orders = $M->getByUser($_SESSION['user']['id']);
    $file = VIEW_PATH . 'orders/my_orders.php';
    if (!file_exists($file)) die("MISSING VIEW: $file");
    include $file;
  }
}
