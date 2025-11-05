<?php
class AccountController {
  private PDO $db;

  public function __construct(PDO $db) {
    $this->db = $db;
    if (session_status() === PHP_SESSION_NONE) { session_start(); }
  }

  private function isLoggedIn(): bool {
    return !empty($_SESSION['user']) || !empty($_SESSION['user_id']);
  }
  private function requireLogin(): void {
    if (!$this->isLoggedIn()) { header('Location: ?r=login'); exit; }
  }
  private function uid(): int {
    if (!empty($_SESSION['user']['id'])) return (int)$_SESSION['user']['id'];
    if (!empty($_SESSION['user_id']))     return (int)$_SESSION['user_id'];
    return 0;
  }
  private function fetchUser(int $id): array {
    $st = $this->db->prepare("SELECT id, username, email, full_name, phone, address, password, role FROM users WHERE id=?");
    $st->execute([$id]);
    return $st->fetch(PDO::FETCH_ASSOC) ?: [];
  }
  private function redirect(string $r): never { header('Location: ?r='.$r); exit; }

  public function index(): void { $this->requireLogin(); $this->info(); }

  public function info(): void {
    $this->requireLogin();
    $u = $this->fetchUser($this->uid());
    $candidates = [
      __DIR__ . '/../views/account/info.php',
      __DIR__ . '/../account/info.php',
      __DIR__ . '/../views/account/index.php',
      __DIR__ . '/../account/index.php',
    ];
    foreach ($candidates as $v) { if (is_file($v)) { include $v; return; } }
    header('Content-Type: text/plain; charset=utf-8'); echo "Thông tin tài khoản\n"; print_r($u);
  }

  public function edit(): void {
    $this->requireLogin();
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') { $this->update(); return; }
    $u = $this->fetchUser($this->uid());
    $candidates = [ __DIR__ . '/../views/account/edit.php', __DIR__ . '/../account/edit.php' ];
    foreach ($candidates as $v) { if (is_file($v)) { include $v; return; } }
    header('Content-Type: text/plain; charset=utf-8'); echo "Form sửa tài khoản\n"; print_r($u);
  }

  public function update(): void {
    $this->requireLogin();
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') { $this->redirect('account/edit'); }

    $id    = $this->uid();
    $name  = trim($_POST['full_name'] ?? '');
    $mail  = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $addr  = trim($_POST['address'] ?? '');

    // Cập nhật thông tin cơ bản
    $st = $this->db->prepare("UPDATE users SET full_name=?, email=?, phone=?, address=? WHERE id=?");
    $st->execute([$name, $mail, $phone, $addr, $id]);

    // Đổi mật khẩu nếu có nhập
    $cur = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $rep = $_POST['confirm_password'] ?? '';

    if ($new !== '' || $rep !== '' || $cur !== '') {
      if ($new === '' || $rep === '' || $cur === '') {
        $_SESSION['flash'][] = ['type'=>'error','text'=>'Vui lòng nhập đủ 3 trường mật khẩu.'];
        $this->redirect('account/edit');
      }
      if ($new !== $rep) {
        $_SESSION['flash'][] = ['type'=>'error','text'=>'Mật khẩu mới và xác nhận không khớp.'];
        $this->redirect('account/edit');
      }
      // kiểm tra mật khẩu hiện tại
      $u = $this->fetchUser($id);
      $hash = $u['password'] ?? '';
      if (!$hash || !password_verify($cur, $hash)) {
        $_SESSION['flash'][] = ['type'=>'error','text'=>'Mật khẩu hiện tại không đúng.'];
        $this->redirect('account/edit');
      }
      $newHash = password_hash($new, PASSWORD_DEFAULT);
      $up = $this->db->prepare("UPDATE users SET password=? WHERE id=?");
      $up->execute([$newHash, $id]);
    }

    // Refresh session
    if (!empty($_SESSION['user'])) {
      $_SESSION['user']['full_name'] = $name;
      $_SESSION['user']['email']     = $mail;
      $_SESSION['user']['phone']     = $phone;
      $_SESSION['user']['address']   = $addr;
    }

    $_SESSION['flash'][] = ['type'=>'success','text'=>'Cập nhật tài khoản thành công.'];
    $this->redirect('account');
  }
}
