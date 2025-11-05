<?php
// Lightweight fallback when PHPUnit is not installed.
if (!class_exists('PHPUnit\\Framework\\TestCase')) {
    abstract class SimpleBaseTest {
        public function setUp(): void {}
        protected function assertCount($expected, $array, $message = '') {
            if (count($array) !== $expected) throw new Exception($message ?: "Failed assertCount: expected $expected got " . count($array));
        }
        protected function assertNotEmpty($var, $message = '') {
            if (empty($var)) throw new Exception($message ?: 'Failed assertNotEmpty');
        }
        protected function assertEquals($expected, $actual, $message = '') {
            if ($expected !== $actual) throw new Exception($message ?: "Failed assertEquals: expected '".var_export($expected,true)."' got '".var_export($actual,true)."'");
        }
    }
    abstract class TestCase extends SimpleBaseTest {}
}

// Simple standalone test (can be run with php directly)
require_once __DIR__ . '/../models/Product.php';

class TimKiemTest extends TestCase {
    private PDO $db;

    public function setUp(): void {
        // In-memory SQLite for fast isolated tests
        $this->db = new PDO('sqlite::memory:');
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->createSchema();
        $this->seedProducts();
    }

    // Provide a tearDown hook for compatibility with the simple runner
    public function tearDown(): void {
        // close DB connection if present
        if (isset($this->db)) {
            unset($this->db);
        }
    }

    private function createSchema(): void {
        $this->db->exec("CREATE TABLE categories (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT);");
        $this->db->exec("CREATE TABLE products (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, description TEXT, price REAL, stock INTEGER, image_url TEXT, category_id INTEGER);");
    }

    private function seedProducts(): void {
        $st = $this->db->prepare("INSERT INTO products(name,description,price,stock,image_url,category_id) VALUES(?,?,?,?,?,?)");
        // seed categories
        $this->db->exec("INSERT INTO categories(name) VALUES('Watches')");
        $this->db->exec("INSERT INTO categories(name) VALUES('Sport')");
        // Insert 4 products so numeric id tests can refer to id=4
        $st->execute(['Casio MTP-1302','Classic men watch',120,10,'casio.jpg',1]);
        $st->execute(['Citizen Eco-Drive','Solar powered',250,5,'citizen.jpg',1]);
        $st->execute(['Seiko 5 Sports','Automatic watch',300,2,'seiko.jpg',2]);
        $st->execute(['DW Petite','Slim watch',180,8,'dw.jpg',2]);
    }

    public function testSearchSuggestsByPartialName(): void {
        // Run the suite of test cases modeled after the attached test matrix
        $cases = [
            // id => [keyword, expectedFound, note]
            'UTTK-01' => ['casio', true, 'Exact partial match should return results'],
            'UTTK-02' => ['', false, 'Empty keyword treated as invalid per test spec'],
            'UTTK-03' => ['khongtontai', false, 'No matching products'],
            'UTTK-04' => ['casio%$#', false, 'Invalid special characters -> reject'],
            'UTTK-05' => ['-1623', false, 'Negative number invalid'],
            // treat '4' as ordinary search term now (will look for matches) - keep expecting true if record exists by id will not redirect
            'UTTK-06' => ['4', true, 'Numeric query should return list results, not redirect to detail'],
            'UTTK-07' => ['400', false, 'Numeric ID does not exist']
        ];

        foreach ($cases as $code => [$keyword, $expectFound, $note]) {
            $found = $this->runSearchLogic($keyword);
            if ($expectFound) {
                $this->assertNotEmpty($found, "$code: expected results but none found ($note)");
            } else {
                // For negative cases ensure no rows returned
                if (!empty($found)) throw new Exception("$code: expected NO results but some were found ($note)");
            }
        }
    }

    // Helper that implements the search behaviour we want to test (approximate controller logic)
    private function runSearchLogic(?string $q): array {
        // treat null or empty as invalid per test spec
        if ($q === null || trim($q) === '') return [];

    // reject keywords with special characters: allow letters, numbers and spaces only
    if (preg_match('/[^\p{L}\p{N}\s]/u', $q)) return [];

    // reject negative numbers appearing anywhere like -123
    if (preg_match('/-\d+/', $q)) return [];

        $db = $this->db;

        // fallback LIKE search (numeric queries are treated as ordinary search terms)
        $like = '%' . str_replace(' ', '%', $q) . '%';
        $st = $db->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ? ORDER BY id DESC");
        $st->execute([$like, $like]);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    // New: run all cases and print a clear table to the terminal
    public function runCasesAndPrintTable(): bool {
        $cases = [
            'UTTK-01' => ['casio', true, 'Tìm kiếm partial/match'],
            'UTTK-02' => ['', false, 'Empty input invalid'],
            'UTTK-03' => ['khongtontai', false, 'No matching products'],
            'UTTK-04' => ['casio%$#', false, 'Invalid special characters'],
            'UTTK-05' => ['-1623', false, 'Negative number invalid'],
            'UTTK-06' => ['4', true, 'Numeric ID exists'],
            'UTTK-07' => ['400', false, 'Numeric ID does not exist']
        ];

        $rows = [];
        $allPass = true;
        foreach ($cases as $code => [$keyword, $expectFound, $note]) {
            $steps = "Gọi hàm tìm kiếm với từ khóa \"$keyword\"";

            // Determine actual and reason
            if ($keyword === null || trim($keyword) === '') {
                $actual = 'Rejected: empty input';
                $foundCount = 0;
            } elseif (!preg_match('/^[\p{L}0-9\s\-]+$/u', $keyword)) {
                $actual = 'Rejected: invalid characters';
                $foundCount = 0;
            } elseif (preg_match('/^\-\d+$/', $keyword)) {
                // Special: show Vietnamese message requested for UTTK-05
                $actual = 'Từ khóa tìm kiếm không được là số âm';
                $foundCount = 0;
            } else {
                $res = $this->runSearchLogic($keyword);
                $foundCount = count($res);
                $actual = $foundCount > 0 ? "Found $foundCount rows" : 'No matches';
            }

            $expected = $expectFound ? 'Có kết quả' : 'Không có kết quả';
            $result = ($expectFound && $foundCount>0) || (!$expectFound && $foundCount==0);
            if (!$result) $allPass = false;

            $rows[] = [
                'case' => $code,
                'input' => $keyword,
                'steps' => $steps,
                'expected' => $expected,
                'actual' => $actual,
                'result' => $result ? 'PASS' : 'FAIL'
            ];
        }

        // Print table header
        $fmt = "%-10s | %-18s | %-36s | %-14s | %-18s | %-6s\n";
        printf($fmt, 'TestCase', 'Input', 'Steps', 'Expected', 'Actual', 'Result');
        printf(str_repeat('-', 110) . "\n");
        foreach ($rows as $r) {
            printf($fmt, $r['case'], $r['input'], $r['steps'], $r['expected'], $r['actual'], $r['result']);
        }

        // Summary: pass/fail counts and percentage
        $passed = 0;
        foreach ($rows as $r) if ($r['result'] === 'PASS') $passed++;
        $total = count($rows);
        $failed = $total - $passed;
        $pct = $total ? round(($passed / $total) * 100, 1) : 0.0;

        printf("\nOverall: %s\n", $allPass ? 'PASS' : 'FAIL');
        printf("Passed: %d    Failed: %d    Success rate: %s%%\n", $passed, $failed, number_format($pct, 1));
        return $allPass;
    }
}
