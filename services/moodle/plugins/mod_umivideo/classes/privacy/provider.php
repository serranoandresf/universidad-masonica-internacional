<?php
namespace mod_umivideo\privacy;
defined('MOODLE_INTERNAL') || die();
use core_privacy\local\metadata\collection;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\local\request\contextlist;
use core_privacy\local\request\userlist;
use core_privacy\local\request\writer;

class provider implements
 \core_privacy\local\metadata\provider,
 \core_privacy\local\request\plugin\provider,
 \core_privacy\local\request\core_userlist_provider {

 public static function get_metadata(collection $collection): collection {
  $collection->add_database_table('umivideo_progress', [
   'umivideoid' => 'privacy:metadata:progress:activity',
   'userid' => 'privacy:metadata:progress:userid',
   'resumeat' => 'privacy:metadata:progress:resumeat',
   'duration' => 'privacy:metadata:progress:duration',
   'watchedseconds' => 'privacy:metadata:progress:watchedseconds',
   'timecreated' => 'privacy:metadata:progress:timecreated',
   'timemodified' => 'privacy:metadata:progress:timemodified',
  ], 'privacy:metadata:progress');
  $collection->add_database_table('umivideo_segment', [
   'progressid' => 'privacy:metadata:segment:progressid',
   'startseconds' => 'privacy:metadata:segment:startseconds',
   'endseconds' => 'privacy:metadata:segment:endseconds',
  ], 'privacy:metadata:segment');
  return $collection;
 }

 public static function get_contexts_for_userid(int $userid): contextlist {
  $list = new contextlist();
  $sql = "SELECT DISTINCT c.id FROM {context} c
   JOIN {course_modules} cm ON cm.id = c.instanceid AND c.contextlevel = :level
   JOIN {modules} m ON m.id = cm.module AND m.name = :module
   JOIN {umivideo} v ON v.id = cm.instance
   JOIN {umivideo_progress} p ON p.umivideoid = v.id
   WHERE p.userid = :userid";
  $list->add_from_sql($sql, ['level' => CONTEXT_MODULE, 'module' => 'umivideo', 'userid' => $userid]);
  return $list;
 }

 public static function get_users_in_context(userlist $userlist): void {
  $context = $userlist->get_context();
  if (!$context instanceof \context_module) {
   return;
  }
  $sql = "SELECT p.userid FROM {course_modules} cm
   JOIN {modules} m ON m.id = cm.module AND m.name = :module
   JOIN {umivideo} v ON v.id = cm.instance
   JOIN {umivideo_progress} p ON p.umivideoid = v.id
   WHERE cm.id = :cmid";
  $userlist->add_from_sql('userid', $sql, ['module' => 'umivideo', 'cmid' => $context->instanceid]);
 }

 public static function export_user_data(approved_contextlist $contextlist): void {
  global $DB;
  $userid = (int)$contextlist->get_user()->id;
  foreach ($contextlist->get_contexts() as $context) {
   if (!$context instanceof \context_module) {
    continue;
   }
   $cm = get_coursemodule_from_id('umivideo', $context->instanceid, 0, false, IGNORE_MISSING);
   if (!$cm) {
    continue;
   }
   $p = $DB->get_record('umivideo_progress', ['umivideoid' => $cm->instance, 'userid' => $userid]);
   if (!$p) {
    continue;
   }
   $segments = $DB->get_records('umivideo_segment', ['progressid' => $p->id], 'startseconds ASC');
   writer::with_context($context)->export_data([], (object)[
    'activityid' => (int)$cm->instance, 'resumeat_seconds' => (float)$p->resumeat,
    'media_duration_seconds' => (float)$p->duration, 'unique_watched_seconds' => (float)$p->watchedseconds,
    'timecreated' => (int)$p->timecreated, 'timemodified' => (int)$p->timemodified,
    'watched_intervals' => array_values(array_map(static fn($s) => [
     'start_seconds' => (float)$s->startseconds, 'end_seconds' => (float)$s->endseconds,
    ], $segments)),
   ]);
  }
 }

 public static function delete_data_for_all_users_in_context(\context $context): void {
  if ($context->contextlevel !== CONTEXT_MODULE) {
   return;
  }
  $cm = get_coursemodule_from_id('umivideo', $context->instanceid, 0, false, IGNORE_MISSING);
  if ($cm) {
   self::delete_progress(['umivideoid' => (int)$cm->instance]);
  }
 }

 public static function delete_data_for_user(approved_contextlist $contextlist): void {
  $userid = (int)$contextlist->get_user()->id;
  foreach ($contextlist->get_contexts() as $context) {
   if (!$context instanceof \context_module) {
    continue;
   }
   $cm = get_coursemodule_from_id('umivideo', $context->instanceid, 0, false, IGNORE_MISSING);
   if ($cm) {
    self::delete_progress(['umivideoid' => (int)$cm->instance, 'userid' => $userid]);
   }
  }
 }

 public static function delete_data_for_users(approved_userlist $userlist): void {
  global $DB;
  $context = $userlist->get_context();
  if (!$context instanceof \context_module) {
   return;
  }
  $cm = get_coursemodule_from_id('umivideo', $context->instanceid, 0, false, IGNORE_MISSING);
  $users = $userlist->get_userids();
  if (!$cm || !$users) {
   return;
  }
  list($insql, $params) = $DB->get_in_or_equal($users, SQL_PARAMS_NAMED);
  $params['videoid'] = (int)$cm->instance;
  self::delete_progress_select('umivideoid = :videoid AND userid ' . $insql, $params);
 }

 private static function delete_progress(array $conditions): void {
  global $DB;
  $allowed = ['umivideoid', 'userid'];
  $where = [];
  foreach ($conditions as $field => $value) {
   if (!in_array($field, $allowed, true)) {
    throw new \coding_exception('Unsupported privacy condition');
   }
   $where[] = $field . ' = :' . $field;
  }
  $wheresql = implode(' AND ', $where);
  $userids = $DB->get_fieldset_select('umivideo_progress', 'userid', $wheresql, $conditions);
  $ids = $DB->get_fieldset_select('umivideo_progress', 'id', $wheresql, $conditions);
  self::delete_segments($ids);
  $DB->delete_records('umivideo_progress', $conditions);

  if (!empty($conditions['umivideoid'])) {
   self::recalculate_completion((int)$conditions['umivideoid'], $userids);
  }
 }

 private static function delete_progress_select(string $where, array $params): void {
  global $DB;
  $userids = $DB->get_fieldset_select('umivideo_progress', 'userid', $where, $params);
  $ids = $DB->get_fieldset_select('umivideo_progress', 'id', $where, $params);
  self::delete_segments($ids);
  $DB->delete_records_select('umivideo_progress', $where, $params);

  if (!empty($params['videoid'])) {
   self::recalculate_completion((int)$params['videoid'], $userids);
  }
 }

 /**
  * Recalculate automatic activity completion after privacy deletion.
  *
  * @param int $activityid
  * @param array $userids
  */
 private static function recalculate_completion(int $activityid, array $userids): void {
  if (!$userids) {
   return;
  }

  $cm = get_coursemodule_from_instance('umivideo', $activityid, 0, false, IGNORE_MISSING);
  if (!$cm || $cm->completion != COMPLETION_TRACKING_AUTOMATIC) {
   return;
  }

  $completion = new \completion_info(get_course($cm->course));
  if (!$completion->is_enabled($cm)) {
   return;
  }

  foreach (array_unique($userids) as $userid) {
   $completion->update_state($cm, COMPLETION_UNKNOWN, (int)$userid);
  }
 }

 private static function delete_segments(array $ids): void {
  global $DB;
  if ($ids) {
   list($insql, $params) = $DB->get_in_or_equal($ids, SQL_PARAMS_NAMED);
   $DB->delete_records_select('umivideo_segment', "progressid {$insql}", $params);
  }
 }
}
