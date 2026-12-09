<?php
defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/umivideo/backup/moodle2/restore_umivideo_stepslib.php');
class restore_umivideo_activity_task extends restore_activity_task {
 protected function define_my_settings(): void {}
 protected function define_my_steps(): void {
  $this->add_step(new restore_umivideo_activity_structure_step('umivideo_structure', 'umivideo.xml'));
 }
 public static function define_decode_contents(): array { return []; }
 public static function define_decode_rules(): array { return []; }
}
