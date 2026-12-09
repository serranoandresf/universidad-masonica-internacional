<?php
namespace mod_umivideo\external;
defined('MOODLE_INTERNAL') || die();
use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;
use mod_umivideo\local\video;

class get_progress extends external_api {
 public static function execute_parameters(): external_function_parameters {
  return new external_function_parameters(['cmid' => new external_value(PARAM_INT, 'Course module ID')]);
 }
 public static function execute(int $cmid): array {
  global $DB, $USER;
  $params = self::validate_parameters(self::execute_parameters(), ['cmid' => $cmid]);
  $cm = get_coursemodule_from_id('umivideo', $params['cmid'], 0, false, MUST_EXIST);
  $course = get_course($cm->course);
  require_login($course, false, $cm);
  $context = \context_module::instance($cm->id);
  self::validate_context($context);
  require_capability('mod/umivideo:view', $context);
  $activity = $DB->get_record('umivideo', ['id' => $cm->instance], '*', MUST_EXIST);
  $file = video::get_file($context, (int)$activity->id);
  if (!$file) {
   throw new \moodle_exception('novideo', 'mod_umivideo');
  }
  $p = $DB->get_record('umivideo_progress', ['umivideoid' => $activity->id, 'userid' => $USER->id]);
  $duration = $p ? (float)$p->duration : 0.0;
  $watched = $p ? (float)$p->watchedseconds : 0.0;
  $percent = $duration > 0 ? min(100.0, $watched / $duration * 100.0) : 0.0;
  return [
   'video_url' => video::get_url($context, (int)$activity->id, $file),
   'resumeat' => $p ? (float)$p->resumeat : 0.0,
   'duration' => $duration,
   'watchedseconds' => $watched,
   'watchedpercent' => round($percent, 2),
   'completed' => !empty($activity->completionwatched) && \\mod_umivideo\\local\\progress::has_met_threshold($watched, $duration, (int)$activity->completionpercent),
   'completionpercent' => (int)$activity->completionpercent,
  ];
 }
 public static function execute_returns(): external_single_structure {
  return new external_single_structure([
   'video_url' => new external_value(PARAM_URL, 'Private video URL'),
   'resumeat' => new external_value(PARAM_FLOAT, 'Resume position in seconds'),
   'duration' => new external_value(PARAM_FLOAT, 'Media duration'),
   'watchedseconds' => new external_value(PARAM_FLOAT, 'Unique watched seconds'),
   'watchedpercent' => new external_value(PARAM_FLOAT, 'Unique watched percent'),
   'completed' => new external_value(PARAM_BOOL, 'Completion state'),
   'completionpercent' => new external_value(PARAM_INT, 'Completion threshold'),
  ]);
 }
}
