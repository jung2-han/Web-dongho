<?php
class AuthController
{
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
    }

    /* ===== Helpers ===== */
    private function isLoggedIn(): bool {
        return !empty($_SESSION['user']) || !empty($_SESSION['user_id']);
    }
    private function safeRedirect(string $url): never {
        if (!headers_sent()) {
            header('Location: ' . $url);
        } else {
            echo '<script>location.href=' . json_encode($url) . ';</script>';
            echo '<noscript><meta http-equiv="refresh" content="0;url=' . htmlspecialchars($url, ENT_QUOTES) . '"></noscript>';
        }
        exit;
    }
    private function includeFirst(array $candidates): void {
        foreach ($candidates as $v) {
            if (is_file($v)) { include $v; return; }
        }
        // fallback text
        header('Content-Type: text/plain; charset=utf-8');
        echo "Auth view not found.";
    }

    /* ===== LOGIN ===== */
    public function login(): void
    {
        // Nếu đã đăng nhập, về trang chủ
        if ($this->isLoggedIn()) { $this->safeRedirect('?r='); }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim((string)($_POST['password'] ?? ''));

            if ($username === '' || $password === '') {
                $_SESSION['flash_error'] = 'Vui lòng nhập đủ tên đăng nhập/email và mật khẩu.';
                $this->safeRedirect('?r=login');
            }

            // Cho phép đăng nhập bằng username hoặc email
            $st = $this->db->prepare(
                "SELECT id, username, password, email, full_name, phone, address, role
                 FROM users WHERE username = ? OR email = ? LIMIT 1"
            );
            $st->execute([$username, $username]);
            $u = $st->fetch(PDO::FETCH_ASSOC);

            if (!$u) {
                $_SESSION['flash_error'] = 'Thông tin đăng nhập không chính xác.';
                $this->safeRedirect('?r=login');
            }

            $stored = trim($u['password'] ?? '');
            $passwordOk = false;

            // Modern check
            if ($stored && password_verify($password, $stored)) {
                $passwordOk = true;
            } else {
                // Fallback for legacy hashes: md5 or plain text
                if ($stored && md5($password) === $stored) {
                    $passwordOk = true;
                } elseif ($stored && $password === $stored) {
                    $passwordOk = true;
                }

                // If fallback matched, upgrade stored password to password_hash
                if ($passwordOk) {
                    try {
                        $newHash = password_hash($password, PASSWORD_DEFAULT);
                        $upd = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
                        $upd->execute([$newHash, $u['id']]);
                    } catch (Throwable $e) {
                        // ignore upgrade failure, login can still proceed
                    }
                }
            }

            if (!$passwordOk) {
                $_SESSION['flash_error'] = 'Thông tin đăng nhập không chính xác.';
                $this->safeRedirect('?r=login');
            }

            // Lưu session
            $_SESSION['user'] = [
                'id'        => (int)$u['id'],
                'username'  => $u['username'],
                'email'     => $u['email'],
                'full_name' => $u['full_name'],
                'phone'     => $u['phone'],
                'address'   => $u['address'],
                'role'      => $u['role'] ?? 'user',
            ];
            $_SESSION['user_id'] = (int)$u['id'];
            // Add success flash
            $_SESSION['flash'][] = ['type' => 'success', 'text' => 'Đăng nhập thành công!'];

            // Nếu trước đó có lưu intended (không dùng next trên URL để tránh rối router)
            $next = $_SESSION['intended'] ?? '';
            unset($_SESSION['intended']);
            $this->safeRedirect($next ?: '?r=');
        }

        // GET -> hiển thị form
        $this->includeFirst([
            __DIR__ . '/../views/auth/login.php',
            __DIR__ . '/../auth/login.php',
            __DIR__ . '/../views/login.php',
        ]);
    }

    /* ===== REGISTER ===== */
    public function register(): void
    {
        if (($method = $_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = (string)($_POST['password'] ?? '');
            $confirm  = (string)($_POST['confirm_password'] ?? '');
            $fullName = trim($_POST['full_name'] ?? '');
            $phone    = trim($_POST['phone'] ?? '');
            $address  = trim($_POST['address'] ?? '');

            // Kiểm tra bắt buộc
            if ($username === '' || $email === '' || $password === '' || $confirm === '') {
                $_SESSION['flash_error'] = 'Vui lòng nhập đủ các trường bắt buộc.';
                $this->safeRedirect('?r=register');
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['flash_error'] = 'Email không hợp lệ.';
                $this->safeRedirect('?r=register');
            }
            if ($password !== $confirm) {
                $_SESSION['flash_error'] = 'Mật khẩu xác nhận không khớp.';
                $this->safeRedirect('?r=register');
            }

            // Kiểm tra trùng username / email
            $st = $this->db->prepare("SELECT 1 FROM users WHERE username = ? OR email = ? LIMIT 1");
            $st->execute([$username, $email]);
            if ($st->fetchColumn()) {
                $_SESSION['flash_error'] = 'Tên đăng nhập hoặc email đã tồn tại.';
                $this->safeRedirect('?r=register');
            }

            // Băm mật khẩu và insert
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins  = $this->db->prepare(
                "INSERT INTO users (username, password, email, full_name, address, phone, role)
                 VALUES (?, ?, ?, ?, ?, ?, 'user')"
            );
            try {
                $ins->execute([$username, $hash, $email, $fullName, $address, $phone]);
            } catch (Throwable $e) {
                // Phòng trường hợp unique constraint
                $_SESSION['flash_error'] = 'Không thể tạo tài khoản. Vui lòng thử lại.';
                $this->safeRedirect('?r=register');
            }

            // Thành công -> về trang đăng nhập
            $_SESSION['flash'][] = ['type' => 'success', 'text' => 'Đăng ký thành công! Vui lòng đăng nhập.'];
            $this->safeRedirect('?r=login');
        }

        // GET -> hiển thị form
        $this->includeFirst([
            __DIR__ . '/../views/auth/register.php',
            __DIR__ . '/../auth/register.php',
            __DIR__ . '/../views/register.php',
        ]);
    }

    /* ===== LOGOUT ===== */
    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        $this->safeRedirect('?r=');
    }

    /* ===== FORGOT (placeholder – giữ nguyên view nếu có) ===== */
    public function forgot(): void
    {
        $this->includeFirst([
            __DIR__ . '/../views/auth/forgot.php',
            __DIR__ . '/../auth/forgot.php',
            __DIR__ . '/../views/forgot.php',
        ]);
    }
}
