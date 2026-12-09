<?php
/**
 * Standalone smoke tests for interval merging and completion thresholds. No DB or PHPUnit required.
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


umi_video_assert($class::has_met_threshold(90.0, 100.0, 90), 'Exactly 90 percent must satisfy a 90 percent rule.');
umi_video_assert(!$class::has_met_threshold(89.99, 100.0, 90), 'Coverage below the threshold must remain incomplete.');
umi_video_assert(!$class::has_met_threshold(30.0, 0.0, 90), 'A zero media duration cannot complete.');
umi_video_assert(!$class::has_met_threshold(100.0, 100.0, 101), 'A threshold above 100 percent is invalid.');
umi_video_assert(!$class::has_met_threshold(-1.0, 100.0, 50), 'Negative coverage is invalid.');
umi_video_assert(!$class::has_met_threshold(NAN, 100.0, 50), 'Non-finite coverage is invalid.');


umi_video_assert($class::accepts_new_coverage(0.0, 20.0, 0, true), 'The first report may contain a bounded 20-second interval.');
umi_video_assert($class::accepts_new_coverage(10.0, 30.0, 10, false), 'A 2x playback interval should fit the elapsed-time window.');
umi_video_assert(!$class::accepts_new_coverage(10.0, 20.0, 2, false), 'Rapid reports cannot add ten seconds after only two seconds.');
umi_video_assert(!$class::accepts_new_coverage(10.0, 11.0, 0, false), 'Same-second bursts cannot add new watched coverage.');
umi_video_assert($class::accepts_new_coverage(10.0, 10.0, 0, false), 'Replayed intervals do not add new coverage.');
umi_video_assert(!$class::accepts_new_coverage(10.0, NAN, 5, false), 'Non-finite candidate coverage is rejected.');

echo "UMI video progress smoke tests passed (16 cases).\n";