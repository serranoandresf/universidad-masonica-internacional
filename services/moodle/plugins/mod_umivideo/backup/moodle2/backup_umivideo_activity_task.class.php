<?php
defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/mod/umivideo/backup/moodle2/backup_umivideo_stepslib.php');
class backup_umivideo_activity_task extends backup_activity_task {
 protected function define_my_settings(): void {}
 protected function define_my_steps(): void {
  $this->add_step(new backup_umivideo_activity_structure_step('umivideo_structure', 'umivideo.xml'));
 }
 public static function encode_content_links($content): string {
  return $content;
 }
}
