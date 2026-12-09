<?php
namespace mod_umivideo;
use mod_umivideo\local\progress;

/** @covers \mod_umivideo\local\progress */
final class progress_test extends \basic_testcase {
 public function test_overlapping_ranges_are_not_double_counted(): void {
  $merged = progress::merge_intervals([
   (object)['startseconds' => 0, 'endseconds' => 10],
   (object)['startseconds' => 8, 'endseconds' => 15],
  ], 12, 20, 100);
  $this->assertCount(1, $merged);
  $this->assertEquals([0.0, 20.0], $merged[0]);
  $this->assertEquals(20.0, progress::total_seconds($merged));
 }
 public function test_disjoint_ranges_remain_separate(): void {
  $merged = progress::merge_intervals([[0, 10], [20, 30]], 40, 50, 100);
  $this->assertCount(3, $merged);
  $this->assertEquals(30.0, progress::total_seconds($merged));
 }
 public function test_ranges_are_clipped_to_duration(): void {
  $merged = progress::merge_intervals([[90, 120]], 80, 110, 100);
  $this->assertEquals([[80.0, 100.0]], $merged);
 }
}
