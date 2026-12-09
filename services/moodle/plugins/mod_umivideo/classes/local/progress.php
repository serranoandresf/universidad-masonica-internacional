<?php
namespace mod_umivideo\local;
defined('MOODLE_INTERNAL') || die();

final class progress {
 public static function merge_intervals(array $existing, float $newstart, float $newend, float $duration): array {
  $ranges = [];
  foreach ($existing as $row) {
   $start = is_object($row) ? (float)$row->startseconds : (float)$row[0];
   $end = is_object($row) ? (float)$row->endseconds : (float)$row[1];
   $start = max(0.0, min($duration, $start));
   $end = max(0.0, min($duration, $end));
   if ($end > $start) {
    $ranges[] = [$start, $end];
   }
  }
  $newstart = max(0.0, min($duration, $newstart));
  $newend = max(0.0, min($duration, $newend));
  if ($newend > $newstart) {
   $ranges[] = [$newstart, $newend];
  }
  usort($ranges, static fn($a, $b) => $a[0] <=> $b[0]);
  $merged = [];
  foreach ($ranges as $range) {
   $last = count($merged) - 1;
   if ($last >= 0 && $range[0] <= $merged[$last][1] + 0.01) {
    $merged[$last][1] = max($merged[$last][1], $range[1]);
   } else {
    $merged[] = $range;
   }
  }
  return $merged;
 }

 public static function has_met_threshold(float $watched, float $duration, int $percent): bool {
  if (!is_finite($watched) || !is_finite($duration) || $duration <= 0 ||
      $watched < 0 || $percent < 1 || $percent > 100) {
   return false;
  }
  $required = $duration * ($percent / 100);
  return $watched >= $required;
 }


 /**
  * Check that new unique playback coverage is paced by server time.
  *
  * @param float $previouscoverage Previously accepted unique coverage.
  * @param float $candidatecoverage Coverage after merging the reported interval.
  * @param int $elapsedseconds Seconds since the prior progress report.
  * @param bool $firstreport Whether this is the first report for this user/activity.
  * @return bool
  */
 public static function accepts_new_coverage(
  float $previouscoverage,
  float $candidatecoverage,
  int $elapsedseconds,
  bool $firstreport = false
 ): bool {
  if (!is_finite($previouscoverage) || !is_finite($candidatecoverage) ||
      $previouscoverage < 0 || $candidatecoverage < 0 || $elapsedseconds < 0) {
   return false;
  }

  $additional = max(0.0, $candidatecoverage - $previouscoverage);
  if ($additional <= 0.01) {
   return true;
  }

  // Permit playback up to 2x speed with a small timestamp/network tolerance.
  // A same-second burst of requests cannot add new watched time.
  $allowed = $firstreport ? 20.0 : (
   $elapsedseconds === 0 ? 0.0 : min(20.0, ($elapsedseconds * 2.0) + 2.0)
  );

  return $additional <= $allowed + 0.01;
 }

 public static function total_seconds(array $ranges): float {
  $total = 0.0;
  foreach ($ranges as $range) {
   $total += max(0.0, (float)$range[1] - (float)$range[0]);
  }
  return round($total, 2);
 }
}
