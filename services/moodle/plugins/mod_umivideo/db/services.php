<?php
defined('MOODLE_INTERNAL') || die();
$functions = [
 'mod_umivideo_get_progress' => [
  'classname' => 'mod_umivideo\external\get_progress',
  'description' => 'Returns the protected video URL and the current user progress.',
  'type' => 'read', 'ajax' => true, 'capabilities' => 'mod/umivideo:view',
 ],
 'mod_umivideo_record_progress' => [
  'classname' => 'mod_umivideo\external\record_progress',
  'description' => 'Stores a bounded playback interval and the current resume position.',
  'type' => 'write', 'ajax' => true, 'capabilities' => 'mod/umivideo:view',
 ],
];
