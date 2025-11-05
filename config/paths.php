<?php
// config/paths.php
// Giả sử BASE_URL đã được set trong index.php (như bạn đã làm)
$BASE = $_SESSION['BASE_URL'] ?? rtrim(str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'])), '/');

// Thư mục ảnh (trên ổ đĩa) & URL ảnh (trên web)
define('IMAGE_DIR', __DIR__ . '/../public/uploads/');
define('IMAGE_URL', ($BASE ? $BASE : '') . '/public/uploads');
define('BASE_PATH', dirname(__DIR__));          // C:\xampp\htdocs\bandongho
define('VIEW_PATH', BASE_PATH . '/views/');     // .../views/
define('CTRL_PATH', BASE_PATH . '/controllers/');
define('MODEL_PATH', BASE_PATH . '/models/');
// Tự tạo thư mục nếu chưa có
if (!is_dir(IMAGE_DIR)) { @mkdir(IMAGE_DIR, 0777, true); }

// Helper chung cho asset (css/js/..)
function asset(string $path): string {
  $base = $_SESSION['BASE_URL'] ?? '';
  return rtrim($base, '/') . '/' . ltrim($path, '/');
}

// Lấy URL ảnh với fallback, có kiểm tra tồn tại file
function img_url(?string $filename, string $fallback = 'placeholder.jpg'): string {
  $name = $filename ?: $fallback;
  $fs   = IMAGE_DIR . $name;
  if (!is_file($fs)) $name = $fallback;
  return IMAGE_URL . '/' . rawurlencode($name);
}
