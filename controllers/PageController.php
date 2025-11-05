<?php
class PageController
{
    private PDO $db;
    public function __construct(PDO $db) {
        $this->db = $db;
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
    }

    /** Trang Giới thiệu */
    public function about(): void
    {
        // Ép đúng loại nội dung HTML
        if (!headers_sent()) {
            header('Content-Type: text/html; charset=utf-8');
        }

        $candidates = [
            __DIR__ . '/../views/about/index.php',
            __DIR__ . '/../about/index.php',
            __DIR__ . '/../views/about.php',
        ];
        foreach ($candidates as $v) {
            if (is_file($v)) { include $v; return; }
        }

        // Fallback HTML ngắn gọn (không dùng text/plain)
        echo '<section style="max-width:960px;margin:24px auto;font:16px/1.6 system-ui">Thiếu view: <code>views/about/index.php</code></section>';
    }

    /** Trang Tin tức */
    public function news(): void
    {
        // Ép đúng loại nội dung HTML
        if (!headers_sent()) {
            header('Content-Type: text/html; charset=utf-8');
        }

        $candidates = [
            __DIR__ . '/../views/news/index.php',
            __DIR__ . '/../news/index.php',
            __DIR__ . '/../views/news.php',
        ];
        foreach ($candidates as $v) {
            if (is_file($v)) { include $v; return; }
        }

        // Fallback HTML ngắn gọn (không dùng text/plain)
        echo '<section style="max-width:960px;margin:24px auto;font:16px/1.6 system-ui">Thiếu view: <code>views/news/index.php</code></section>';
    }
}
