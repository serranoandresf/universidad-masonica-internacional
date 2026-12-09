<?php
defined('MOODLE_INTERNAL') || die();

function umivideo_add_instance($data, $mform = null): int {
 global $DB;
 $id = $DB->insert_record('umivideo', (object)[
  'course' => $data->course, 'name' => $data->name,
  'intro' => $data->intro ?? '', 'introformat' => $data->introformat ?? FORMAT_HTML,
  'completionpercent' => min(100, max(1, (int)($data->completionpercent ?? 90))),
  'completionwatched' => empty($data->completionwatched) ? 0 : 1, 'timemodified' => time(),
 ]);
 $context = context_module::instance($data->coursemodule);
 file_save_draft_area_files($data->videofile ?? 0, $context->id, 'mod_umivideo', 'video', $id,
  ['subdirs' => 0, 'maxfiles' => 1]);
 return $id;
}

function umivideo_update_instance($data, $mform): bool {
 global $DB;
 $id = (int)$data->instance;
 $DB->update_record('umivideo', (object)[
  'id' => $id, 'name' => $data->name,
  'intro' => $data->intro ?? '', 'introformat' => $data->introformat ?? FORMAT_HTML,
  'completionpercent' => min(100, max(1, (int)($data->completionpercent ?? 90))),
  'completionwatched' => empty($data->completionwatched) ? 0 : 1, 'timemodified' => time(),
 ]);
 $context = context_module::instance($data->coursemodule);
 file_save_draft_area_files($data->videofile ?? 0, $context->id, 'mod_umivideo', 'video', $id,
  ['subdirs' => 0, 'maxfiles' => 1]);
 return true;
}

function umivideo_delete_instance($id): bool {
 global $DB;
 if (!$DB->get_record('umivideo', ['id' => $id])) {
  return false;
 }
 $ids = $DB->get_fieldset_select('umivideo_progress', 'id', 'umivideoid = :id', ['id' => $id]);
 if ($ids) {
  list($insql, $params) = $DB->get_in_or_equal($ids, SQL_PARAMS_NAMED);
  $DB->delete_records_select('umivideo_segment', "progressid {$insql}", $params);
 }
 $DB->delete_records('umivideo_progress', ['umivideoid' => $id]);
 $cm = get_coursemodule_from_instance('umivideo', $id, 0, false, IGNORE_MISSING);
 if ($cm) {
  get_file_storage()->delete_area_files(context_module::instance($cm->id)->id,
   'mod_umivideo', 'video', $id);
 }
 $DB->delete_records('umivideo', ['id' => $id]);
 return true;
}

function umivideo_supports(string $feature): ?bool {
 switch ($feature) {
  case FEATURE_MOD_INTRO:
  case FEATURE_SHOW_DESCRIPTION:
  case FEATURE_BACKUP_MOODLE2:
   return true;
  default:
   return null;
 }
}

function umivideo_pluginfile($course, $cm, $context, string $filearea, array $args,
 bool $forcedownload, array $options = []): bool {
 if ($context->contextlevel !== CONTEXT_MODULE || $filearea !== 'video') {
  return false;
 }
 require_login($course, false, $cm);
 require_capability('mod/umivideo:view', $context);
 $itemid = (int)array_shift($args);
 if ($itemid !== (int)$cm->instance || empty($args)) {
  return false;
 }
 $filename = array_pop($args);
 $filepath = empty($args) ? '/' : '/' . implode('/', $args) . '/';
 $file = get_file_storage()->get_file($context->id, 'mod_umivideo', 'video',
  $itemid, $filepath, $filename);
 if (!$file || $file->is_directory()) {
  return false;
 }
 send_stored_file($file, 0, 0, false, $options);
}

function umivideo_get_completion_state($course, $cm, $userid, $type) {
 global $DB;
 $activity = $DB->get_record('umivideo', ['id' => $cm->instance], '*', IGNORE_MISSING);
 if (!$activity || empty($activity->completionwatched)) {
  return $type;
 }
 $progress = $DB->get_record('umivideo_progress', [
  'umivideoid' => $activity->id, 'userid' => $userid,
 ]);
 if (!$progress || $progress->duration <= 0) {
  return false;
 }
 return (float)$progress->watchedseconds >=
  ((float)$progress->duration * ((int)$activity->completionpercent / 100));
}
