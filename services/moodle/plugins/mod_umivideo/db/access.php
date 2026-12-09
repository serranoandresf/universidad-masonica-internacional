<?php
defined('MOODLE_INTERNAL') || die();
$capabilities = [
 'mod/umivideo:addinstance' => [
  'riskbitmask' => RISK_XSS, 'captype' => 'write', 'contextlevel' => CONTEXT_COURSE,
  'archetypes' => ['manager' => CAP_ALLOW, 'editingteacher' => CAP_ALLOW],
  'clonepermissionsfrom' => 'moodle/course:manageactivities',
 ],
 'mod/umivideo:view' => [
  'captype' => 'read', 'contextlevel' => CONTEXT_MODULE,
  'archetypes' => [
   'guest' => CAP_PREVENT, 'student' => CAP_ALLOW, 'teacher' => CAP_ALLOW,
   'editingteacher' => CAP_ALLOW, 'manager' => CAP_ALLOW,
  ],
 ],
];
