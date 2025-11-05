<?php
// ==== FRONT CONTROLLER ====
// Chỉ thêm chốt chặn đăng nhập tại đây. Không thay đổi bố cục/menu/layout khác.
session_start();

/* 1) BASE_URL (để assets hoạt động đúng khi chạy trong thư mục con) */
require_once __DIR__ . '/config/paths.php';
$BASE_URL = rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'])), '/');
if ($BASE_URL === '/' || $BASE_URL === '.') $BASE_URL = '';
$_SESSION['BASE_URL'] = $BASE_URL;

/* 2) BOOTSTRAP */
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/routes.php';

/* 3) Autoload models/controllers */
spl_autoload_register(function($class){
  foreach (['models','controllers'] as $dir) {
    $path = __DIR__ . "/$dir/$class.php";
    if (is_file($path)) { require_once $path; return; }
  }
});

/* 4) Login Guard — chỉ xử lý đúng 2 tình huống cần chặn:
      - Chưa đăng nhập mà gọi ?r=cart/add (Thêm giỏ hàng)
      - Chưa đăng nhập mà vào ?r=account hoặc account/*
   -> Ghi lại URL hiện tại vào $_SESSION['intended'] rồi chuyển sang ?r=login
*/
$r = $_GET['r'] ?? '';
$notLogged = empty($_SESSION['user']) && empty($_SESSION['user_id']);
$needLogin = false;

if ($notLogged) {
  if ($r === 'cart/add' || $r === 'account' || (function_exists('str_starts_with') && str_starts_with($r, 'account/'))) {
    $needLogin = true;
  }
}

if ($needLogin) {
  $_SESSION['intended'] = $_SERVER['REQUEST_URI'] ?? ($BASE_URL . '/');
  header('Location: ?r=login');
  exit;
}

/* 5) Khởi tạo controller theo route và render */
$db = (new Database())->getConnection();
[$controllerClass, $action] = resolve_route($r);

$controller = new $controllerClass($db);
ob_start();
$controller->$action();
$content = ob_get_clean();

/* 6) Layout (giữ nguyên bố cục/menu của bạn) */
include __DIR__ . '/views/layouts/header.php';
echo $content;
include __DIR__ . '/views/layouts/footer.php';
