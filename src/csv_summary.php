<?php

function summarize_csv_numbers(string $content): array
{
    $lines = preg_split('/\R/', trim($content));
    $header = str_getcsv(array_shift($lines), ',', '"', '\\');
    $sums = array_fill_keys($header, 0.0);
    $counts = array_fill_keys($header, 0);

    foreach ($lines as $line) {
        if ($line === '') {
            continue;
        }

        $row = str_getcsv($line, ',', '"', '\\');
        foreach ($header as $index => $column) {
            if (!isset($row[$index]) || !is_numeric($row[$index])) {
                continue;
            }
            $sums[$column] += (float) $row[$index];
            $counts[$column] += 1;
        }
    }

    return ['sums' => $sums, 'counts' => $counts];
}
