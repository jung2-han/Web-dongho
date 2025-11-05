<?php
require_once __DIR__ . '/danhgiatest.php';
// Use table runner when available
$t = new DanhGiaTest();
$t->setUp();
$ok = true;
try {
    if (method_exists($t, 'runCasesAndPrintTable')) {
        $ok = $t->runCasesAndPrintTable();
    } else {
        $t->testAddReviewAndForProduct();
        $t->testAddReviewValidationFailsForEmptyComment();
    }
} catch (Exception $e) {
    fwrite(STDERR, "ERROR while running tests: " . $e->getMessage() . "\n");
    $ok = false;
}

if ($ok) {
    echo "DanhGiaTest: PASS\n";
    exit(0);
} else {
    echo "DanhGiaTest: FAIL\n";
    exit(2);
}
