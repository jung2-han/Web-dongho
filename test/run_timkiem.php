<?php
// Simple CLI runner for timkiem test (no PHPUnit required)
require_once __DIR__ . '/timkiemtest.php';

$t = new TimKiemTest();
$t->setUp();
$ok = true;
try {
    $ok = $t->runCasesAndPrintTable();
} catch (Exception $e) {
    fwrite(STDERR, "ERROR while running tests: " . $e->getMessage() . "\n");
    $ok = false;
}
$t->tearDown();

if ($ok) {
    echo "TimKiemTest: PASS\n";
    exit(0);
} else {
    echo "TimKiemTest: FAIL\n";
    exit(2);
}
