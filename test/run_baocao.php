<?php
require_once __DIR__ . '/baocaotest.php';

$t = new BaoCaoTest();
$t->setUp();
$ok = true;
try {
    if (method_exists($t, 'runCasesAndPrintTable')) {
        // supply TestAdminController instance inside test
    $testAdmin = new TestAdminController($t->getDb());
        // temporarily inject into test object for use
        $t->testAdmin = $testAdmin;
        $ok = $t->runCasesAndPrintTable();
    } else {
        $t->testExportStatsQueryReturnsRowsAndTotals();
    }
} catch (Exception $e) {
    fwrite(STDERR, "ERROR while running tests: " . $e->getMessage() . "\n");
    $ok = false;
}

if ($ok) {
    echo "BaoCaoTest: PASS\n";
    exit(0);
} else {
    echo "BaoCaoTest: FAIL\n";
    exit(2);
}
