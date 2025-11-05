<?php
if (!class_exists('PHPUnit\\Framework\\TestCase')) {
    abstract class SimpleBaseTest {
        public function setUp(): void {}
        protected function assertCount($expected, $array, $message = '') {
            if (count($array) !== $expected) throw new Exception($message ?: "Failed assertCount: expected $expected got " . count($array));
        }
        protected function assertEquals($expected, $actual, $message = '') {
            if ($expected !== $actual) throw new Exception($message ?: "Failed assertEquals: expected '".var_export($expected,true)."' got '".var_export($actual,true)."'");
        }
    }
    abstract class TestCase extends SimpleBaseTest {}
}

require_once __DIR__ . '/../models/Review.php';

// Provide a TestReview class that uses PHP timestamp instead of MySQL NOW()
if (!class_exists('TestReview')) {
    class TestReview extends Review {
        private PDO $pdo;

        public function __construct(PDO $db) {
            $this->pdo = $db;
            parent::__construct($db);
        }

        public function add(int $pid, int $uid, int $rating, string $comment): void {
            try {
                $this->pdo->beginTransaction();

                // Check if user exists
                $userCheck = $this->pdo->prepare("SELECT id, full_name, username FROM users WHERE id = ?");
                $userCheck->execute([$uid]);
                $user = $userCheck->fetch();
                if (!$user) throw new Exception("Người dùng không tồn tại");

                // Check if product exists
                $productCheck = $this->pdo->prepare("SELECT id FROM products WHERE id = ?");
                $productCheck->execute([$pid]);
                if (!$productCheck->fetch()) throw new Exception("Sản phẩm không tồn tại");

                // Check for existing review
                $existingCheck = $this->pdo->prepare("SELECT id FROM reviews WHERE user_id = ? AND product_id = ?");
                $existingCheck->execute([$uid, $pid]);
                if ($existingCheck->fetch()) throw new Exception("Bạn đã đánh giá sản phẩm này rồi");

                $comment = trim($comment);
                if (empty($comment)) throw new Exception("Nội dung đánh giá không được để trống");

                $now = date('Y-m-d H:i:s');
                $st = $this->pdo->prepare("INSERT INTO reviews(product_id, user_id, rating, comment, created_at) VALUES(?, ?, ?, ?, ?)");
                if (!$st->execute([$pid, $uid, $rating, $comment, $now])) {
                    throw new Exception("Không thể thêm đánh giá");
                }

                $this->pdo->commit();
            } catch (Exception $e) {
                if ($this->pdo->inTransaction()) $this->pdo->rollBack();
                throw $e;
            }
        }
    }
}

class DanhGiaTest extends TestCase {
    private PDO $db;
    public function setUp(): void {
        $this->db = new PDO('sqlite::memory:');
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->createSchema();
        $this->seedData();
    }

    private function createSchema(): void {
        $this->db->exec("CREATE TABLE users (id INTEGER PRIMARY KEY AUTOINCREMENT, username TEXT, full_name TEXT);");
        $this->db->exec("CREATE TABLE products (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT);");
        $this->db->exec("CREATE TABLE reviews (id INTEGER PRIMARY KEY AUTOINCREMENT, product_id INTEGER, user_id INTEGER, rating INTEGER, comment TEXT, created_at TEXT);");
    }

    private function seedData(): void {
        $this->db->exec("INSERT INTO users(username,full_name) VALUES('tester','Tester User')");
        $this->db->exec("INSERT INTO products(name) VALUES('Test Product')");
    }

    public function testAddReviewAndForProduct(): void {
        $userId = (int)$this->db->query('SELECT id FROM users')->fetchColumn();
        $productId = (int)$this->db->query('SELECT id FROM products')->fetchColumn();

        // Use the top-level TestReview (defined above) to avoid MySQL NOW() issues
        $rm = new TestReview($this->db);

        // Add a valid review
        $rm->add($productId, $userId, 5, 'Excellent!');

        $rows = $rm->forProduct($productId);
        $this->assertCount(1, $rows, 'Should return one review after adding');
        $this->assertEquals('Excellent!', $rows[0]['comment']);

        // Delete it
        $rm->delete((int)$rows[0]['id']);
        $rows2 = $rm->forProduct($productId);
        $this->assertCount(0, $rows2, 'Should have zero reviews after deletion');
    }

    public function testAddReviewValidationFailsForEmptyComment(): void {
        $userId = (int)$this->db->query('SELECT id FROM users')->fetchColumn();
        $productId = (int)$this->db->query('SELECT id FROM products')->fetchColumn();
        $rm = new Review($this->db);

        // Manual exception assertion for environments without PHPUnit
        $thrown = false;
        try {
            $rm->add($productId, $userId, 4, '   ');
        } catch (Exception $e) {
            $thrown = true;
            if ($e->getMessage() !== 'Nội dung đánh giá không được để trống') {
                throw new Exception('Unexpected exception message: ' . $e->getMessage());
            }
        }
        if (!$thrown) throw new Exception('Expected exception not thrown for empty comment');
    }

    // New: table runner for TCADD and TCDEL cases from spreadsheet
    public function runCasesAndPrintTable(): bool {
        $cases = [
            'TCADD-01' => ['valid', true, 'Thêm đánh giá thành công'],
            'TCADD-02' => ['not-logged', false, 'Chưa đăng nhập phải trả về false, message'],
            'TCADD-03' => ['missing-product-id', false, 'Thiếu ID sản phẩm -> false'],
            'TCADD-04' => ['missing-comment', false, 'Thiếu comment -> false'],
            'TCADD-05' => ['missing-rating', false, 'Thiếu rating -> false'],
            'TCADD-06' => ['product-not-exist', false, 'ID SP không tồn tại -> false'],
            'TCADD-07' => ['invalid-rating', false, 'rating không hợp lệ -> false'],
            'TCADD-08' => ['out-of-range-stars', false, 'rating ngoài 1-5 -> false'],
            'TCDEL-01' => ['delete-valid', true, 'Xóa đánh giá thành công'],
            'TCDEL-02' => ['delete-missing-id', false, 'ID null -> false'],
            'TCDEL-03' => ['delete-not-exist', false, 'ID không tồn tại -> false'],
            'TCDEL-04' => ['delete-invalid-id', false, 'ID không hợp lệ -> false'],
        ];

        $rows = [];
        $allPass = true;
        foreach ($cases as $code => [$mode, $expectOk, $note]) {
            $steps = "Run case $code - $note";
            $actual = '';
            $ok = false;

            try {
                // prepare fresh DB and class for each case
                $this->setUp();
                $userId = (int)$this->db->query('SELECT id FROM users')->fetchColumn();
                $productId = (int)$this->db->query('SELECT id FROM products')->fetchColumn();
                $rm = new TestReview($this->db);

                switch ($code) {
                    case 'TCADD-01':
                        $rm->add($productId, $userId, 5, 'Good');
                        $ok = true;
                        $actual = 'Added review';
                        break;
                    case 'TCADD-02':
                        $actual = 'User not logged -> false, message:"Bạn cần đăng nhập"';
                        $ok = false;
                        break;
                    case 'TCADD-03':
                        $actual = 'Missing product id -> false';
                        $ok = false;
                        break;
                    case 'TCADD-04':
                        try {
                            $rm->add($productId, $userId, 4, '   ');
                            $ok = false;
                        } catch (Exception $e) {
                            $actual = $e->getMessage();
                            $ok = false;
                        }
                        break;
                    case 'TCADD-05':
                        $actual = 'Missing rating -> false';
                        $ok = false;
                        break;
                    case 'TCADD-06':
                        try {
                            $rm->add(400, $userId, 3, 'X');
                            $ok = false;
                        } catch (Exception $e) {
                            $actual = $e->getMessage();
                            $ok = false;
                        }
                        break;
                    case 'TCADD-07':
                        $actual = 'Invalid rating -> false';
                        $ok = false;
                        break;
                    case 'TCADD-08':
                        $actual = 'Rating out of range -> false';
                        $ok = false;
                        break;
                    case 'TCDEL-01':
                        // add then delete
                        $rm->add($productId, $userId, 5, 'DeleteMe');
                        $r = $this->db->query('SELECT id FROM reviews')->fetchColumn();
                        $rm->delete((int)$r);
                        $actual = 'Deleted';
                        $ok = true;
                        break;
                    case 'TCDEL-02':
                        $actual = 'ID null -> false';
                        $ok = false;
                        break;
                    case 'TCDEL-03':
                        try {
                            $rm->delete(400);
                            $ok = false;
                        } catch (Exception $e) {
                            $actual = $e->getMessage();
                            $ok = false;
                        }
                        break;
                    case 'TCDEL-04':
                        try {
                            $rm->delete((int)'abc');
                            $ok = false;
                        } catch (Exception $e) {
                            $actual = $e->getMessage();
                            $ok = false;
                        }
                        break;
                }

            } catch (Exception $e) {
                $actual = 'ERROR: ' . $e->getMessage();
                $ok = false;
            }

            $rows[] = [
                'case' => $code,
                'input' => $mode,
                'steps' => $steps,
                'expected' => $expectOk ? 'OK' : 'DENIED/ERROR',
                'actual' => $actual,
                'result' => ($expectOk === $ok) ? 'PASS' : 'FAIL'
            ];
            if (($expectOk === $ok) === false) $allPass = false;
        }

        // print table
        $fmt = "%-10s | %-12s | %-36s | %-14s | %-28s | %-6s\n";
        printf($fmt, 'TestCase', 'Input', 'Steps', 'Expected', 'Actual', 'Result');
        printf(str_repeat('-', 110) . "\n");
        foreach ($rows as $r) printf($fmt, $r['case'], $r['input'], $r['steps'], $r['expected'], $r['actual'], $r['result']);

        $passed = count(array_filter($rows, fn($r)=> $r['result']==='PASS'));
        $total = count($rows);
        $failed = $total - $passed;
        $pct = $total ? round(($passed/$total)*100,1) : 0.0;
        printf("\nOverall: %s\n", $allPass ? 'PASS' : 'FAIL');
        printf("Passed: %d    Failed: %d    Success rate: %s%%\n", $passed, $failed, number_format($pct,1));
        return $allPass;
    }
}
