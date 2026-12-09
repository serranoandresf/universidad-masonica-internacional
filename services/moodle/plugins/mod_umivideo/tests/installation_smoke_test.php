<?php
/**
 * Run after a clean Moodle installation to verify mod_umivideo registration.
 */
define('CLI_SCRIPT', true);
require(dirname(__DIR__, 4) . '/config.php');
require_once($CFG->dirroot . '/lib/completionlib.php');


global $DB;

if (!defined('COMPLETION_TRACKING_AUTOMATIC') || !defined('COMPLETION_VIEW_NOT_REQUIRED')) {
    throw new RuntimeException('Moodle completion constants were not loaded from lib/completionlib.php.');
}

$module = $DB->get_record('modules', ['name' => 'umivideo'], 'id', IGNORE_MISSING);
if (!$module) {
    throw new RuntimeException('Moodle did not register the UMI video activity module.');
}

$manager = $DB->get_manager();
foreach (['umivideo', 'umivideo_progress', 'umivideo_segment'] as $tablename) {
    if (!$manager->table_exists(new xmldb_table($tablename))) {
        throw new RuntimeException('Missing UMI video database table: ' . $tablename);
    }
}

$completionclass = \core_completion\activity_custom_completion::get_cm_completion_class('umivideo');
if ($completionclass !== \mod_umivideo\completion\custom_completion::class) {
    throw new RuntimeException('Moodle did not resolve the UMI video custom completion class.');
}

if ($completionclass::get_defined_custom_rules() !== ['completionwatched']) {
    throw new RuntimeException('Unexpected UMI video completion rule registration.');
}

require_once(\core_component::get_plugin_directory('mod', 'umivideo') . '/lib.php');
$sampleid = $DB->insert_record('umivideo', (object)[
    'course' => SITEID,
    'name' => 'UMI installation test activity',
    'intro' => '',
    'introformat' => FORMAT_HTML,
    'timemodified' => time(),
    'completionpercent' => 85,
    'completionwatched' => 1,
]);
try {
    $cachedinfo = umivideo_get_coursemodule_info((object)[
        'id' => 1,
        'instance' => $sampleid,
        'completion' => COMPLETION_TRACKING_AUTOMATIC,
        'showdescription' => 0,
    ]);
    $rules = (array)($cachedinfo->customdata['customcompletionrules'] ?? []);
    if (array_keys($rules) !== ['completionwatched'] || (int)$rules['completionwatched'] !== 85) {
        throw new RuntimeException('Moodle custom completion metadata must expose only the configured video rule.');
    }
} finally {
    $DB->delete_records('umivideo', ['id' => $sampleid]);
}

$plugindir = \core_component::get_plugin_directory('mod', 'umivideo');
require_once($plugindir . '/backup/moodle2/backup_umivideo_activity_task.class.php');
require_once($plugindir . '/backup/moodle2/restore_umivideo_activity_task.class.php');

if (!class_exists('backup_umivideo_activity_structure_step') ||
        !class_exists('restore_umivideo_activity_structure_step')) {
    throw new RuntimeException('Moodle could not load the UMI video backup/restore structure classes.');
}

if (!class_exists(\mod_umivideo\external\get_progress::class) ||
        !class_exists(\mod_umivideo\external\record_progress::class)) {
    throw new RuntimeException('Moodle could not autoload the UMI video AJAX external functions.');
}

if (!get_capability_info('mod/umivideo:view')) {
    throw new RuntimeException('The UMI video view capability was not registered.');
}

echo "UMI Moodle installation smoke test passed (module, 3 tables, custom completion, AJAX classes, capability).\\n";
