<?php
/**
 * Run after a clean Moodle installation to verify mod_umivideo registration.
 */
define('CLI_SCRIPT', true);
require(dirname(__DIR__, 3) . '/config.php');

global $DB;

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

if (!class_exists(\mod_umivideo\external\get_progress::class) ||
        !class_exists(\mod_umivideo\external\record_progress::class)) {
    throw new RuntimeException('Moodle could not autoload the UMI video AJAX external functions.');
}

if (!get_capability_info('mod/umivideo:view')) {
    throw new RuntimeException('The UMI video view capability was not registered.');
}

echo "UMI Moodle installation smoke test passed (module, 3 tables, custom completion, AJAX classes, capability).\\n";
