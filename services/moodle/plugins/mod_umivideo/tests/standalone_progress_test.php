<?php
/**
 * Standalone smoke tests for interval merging. No DB or PHPUnit required.
 */
define('MOODLE_INTERNAL', true);
require_once(__DIR__ . '/../classes/local/progress.php');

function umi_video_assert(bool $condition, string $message): void {
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$class = 'mod_umivideo\\local\\progress';

$merged = $class::merge_intervals([
    (object)['startseconds' => 0, 'endseconds' => 10],
    (object)['startseconds' => 8, 'endseconds' => 15],
], 12, 20, 100);
umi_video_assert(count($merged) === 1, 'Overlapping intervals should merge to one range.');
umi_video_assert($merged[0] === [0.0, 20.0], 'Merged range should cover seconds 0 through 20.');
umi_video_assert($class::total_seconds($merged) === 20.0, 'Repeated time must not be counted twice.');

$disjoint = $class::merge_intervals([[0, 10], [20, 30]], 40, 50, 100);
umi_video_assert(count($disjoint) === 3, 'Disjoint intervals should remain separate.');
umi_video_assert($class::total_seconds($disjoint) === 30.0, 'Disjoint coverage should total 30 seconds.');

$clipped = $class::merge_intervals([[90, 120]], 80, 110, 100);
umi_video_assert($clipped === [[80.0, 100.0]], 'Intervals must be clipped to media duration.');
umi_video_assert($class::total_seconds($clipped) === 20.0, 'Clipped total should be 20 seconds.');

$empty = $class::merge_intervals([], 20, 20, 100);
umi_video_assert($empty === [], 'Zero-length intervals must not add coverage.');

echo "UMI video interval smoke tests passed (4 cases).\n";
