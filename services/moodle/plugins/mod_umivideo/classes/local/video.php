<?php
namespace mod_umivideo\local;
defined('MOODLE_INTERNAL') || die();

final class video {
 public static function get_file(\context_module $context, int $instanceid) {
  $files = get_file_storage()->get_area_files($context->id, 'mod_umivideo', 'video',
   $instanceid, 'sortorder, itemid, filepath, filename', false);
  foreach ($files as $file) {
   if (strpos(mimeinfo('type', $file->get_filename()), 'video/') === 0) {
    return $file;
   }
  }
  return false;
 }

 public static function get_url(\context_module $context, int $instanceid, \stored_file $file): string {
  return \moodle_url::make_pluginfile_url($context->id, 'mod_umivideo', 'video',
   $instanceid, $file->get_filepath(), $file->get_filename(), false)->out(false);
 }
}
