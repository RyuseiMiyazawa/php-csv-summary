<?php

require __DIR__ . '/../src/csv_summary.php';

$result = summarize_csv_numbers("name,score,hours\nA,80,2\nB,90,3\n");

if ($result['sums']['score'] !== 170.0) {
    fwrite(STDERR, "score sum mismatch\n");
    exit(1);
}

if ($result['counts']['hours'] !== 2) {
    fwrite(STDERR, "hours count mismatch\n");
    exit(1);
}

echo "OK\n";
