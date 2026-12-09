<?php
/**
 * Runtime integration test for the UMI video activity.
 * Runs only against the disposable Moodle/PostgreSQL CI instance.
 */
define('CLI_SCRIPT', true);
require(dirname(__DIR__, 4) . '/config.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->dirroot . '/course/modlib.php');
require_once($CFG->dirroot . '/lib/completionlib.php');
if (!defined('COMPLETION_TRACKING_AUTOMATIC') || !defined('COMPLETION_VIEW_NOT_REQUIRED')) {
    throw new RuntimeException('Moodle completion constants were not loaded from lib/completionlib.php.');
}

global $DB, $CFG, $PAGE, $USER;

function umi_runtime_assert(bool $condition, string $message): void {
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

// Execute as site administrator so the real Moodle permission checks stay enabled.
$adminids = array_filter(array_map('intval', explode(',', (string)$CFG->siteadmins)));
$adminid = reset($adminids);
if (!$adminid) {
    throw new RuntimeException('No site administrator is configured.');
}
$admin = $DB->get_record('user', ['id' => $adminid], '*', MUST_EXIST);
\core\session\manager::set_user($admin);

$course = get_course(SITEID);
if (empty($course->enablecompletion)) {
    $DB->set_field('course', 'enablecompletion', 1, ['id' => SITEID]);
    rebuild_course_cache(SITEID, true);
    $course = get_course(SITEID);
}
$PAGE->set_context(\context_course::instance($course->id));

$moduleid = (int)$DB->get_field('modules', 'id', ['name' => 'umivideo'], MUST_EXIST);
$moduleinfo = (object)[
    'modulename' => 'umivideo',
    'module' => $moduleid,
    'course' => $course->id,
    'section' => 0,
    'visible' => 0,
    'visibleoncoursepage' => 0,
    'name' => 'UMI runtime smoke activity',
    'intro' => '',
    'introformat' => FORMAT_HTML,
    'completion' => COMPLETION_TRACKING_AUTOMATIC,
    'completionview' => COMPLETION_VIEW_NOT_REQUIRED,
    'completionexpected' => 0,
    'completiongradeitemnumber' => null,
    'completionpassgrade' => 0,
    'completionwatched' => 1,
    'completionpercent' => 85,
    'completionwatchedenabled' => 1,
    'groupmode' => 0,
    'groupingid' => 0,
    'showdescription' => 0,
    'showavailability' => 0,
    'availabilityconditionsjson' => '',
    'cmidnumber' => '',
    'downloadcontent' => DOWNLOAD_COURSE_CONTENT_ENABLED,
    'enableaitools' => null,
    'enabledaiactions' => null,
    'conditiongradegroup' => [],
    'conditionfieldgroup' => [],
    'videofile' => 0,
];

$created = add_moduleinfo($moduleinfo, $course);
$cmid = (int)$created->coursemodule;
$activityid = (int)$created->instance;
$context = \context_module::instance($cmid);

try {
    get_file_storage()->create_file_from_string([
        'contextid' => $context->id,
        'component' => 'mod_umivideo',
        'filearea' => 'video',
        'itemid' => $activityid,
        'filepath' => '/',
        'filename' => 'umi-runtime-smoke.mp4',
        'userid' => $USER->id,
    ], 'UMI CI-only video fixture');

    $initial = \mod_umivideo\external\get_progress::execute($cmid);
    umi_runtime_assert(strpos($initial['video_url'], '/pluginfile.php/') !== false,
        'The video URL must use Moodle protected file delivery.');
    umi_runtime_assert((float)$initial['watchedseconds'] === 0.0,
        'A new activity must start with no watched coverage.');

    $result = \mod_umivideo\external\record_progress::execute($cmid, 0.0, 10.0, 10.0, 100.0);
    umi_runtime_assert((float)$result['watchedseconds'] === 10.0,
        'The initial watched interval should be persisted.');

    // An overlapping interval adds only its non-overlapping five seconds.
    $DB->set_field('umivideo_progress', 'timemodified', time() - 5, [
        'umivideoid' => $activityid,
        'userid' => $USER->id,
    ]);
    $result = \mod_umivideo\external\record_progress::execute($cmid, 5.0, 15.0, 15.0, 100.0);
    umi_runtime_assert((float)$result['watchedseconds'] === 15.0,
        'Overlapping watched intervals must not be counted twice.');

    // A rapid request cannot add a full ten seconds of unique coverage.
    $result = \mod_umivideo\external\record_progress::execute($cmid, 20.0, 30.0, 30.0, 100.0);
    umi_runtime_assert((float)$result['watchedseconds'] === 15.0,
        'A burst of progress reports must not inflate unique coverage.');

    // Advance the server-side timestamp between valid reports and reach 85% unique coverage.
    for ($start = 20.0; $start < 90.0; $start += 10.0) {
        $DB->set_field('umivideo_progress', 'timemodified', time() - 5, [
            'umivideoid' => $activityid,
            'userid' => $USER->id,
        ]);
        $result = \mod_umivideo\external\record_progress::execute(
            $cmid,
            $start,
            $start + 10.0,
            $start + 10.0,
            100.0
        );
    }

    umi_runtime_assert((float)$result['watchedseconds'] === 85.0,
        'The activity must accumulate 85% unique watched coverage.');
    umi_runtime_assert($result['completed'] === true,
        'The external API must report completion at the configured 85% threshold.');

    $completion = new \completion_info($course);
    $cm = get_coursemodule_from_id('umivideo', $cmid, 0, false, MUST_EXIST);
    $completion->update_state($cm, COMPLETION_UNKNOWN, $USER->id);
    $completiondata = $completion->get_data($cm, false, $USER->id);
    umi_runtime_assert((int)$completiondata->completionstate === COMPLETION_COMPLETE,
        'Moodle must mark this activity complete at the configured threshold.');

    $resumed = \mod_umivideo\external\get_progress::execute($cmid);
    umi_runtime_assert((float)$resumed['resumeat'] === 90.0,
        'The last resume position must be available on a later session.');
    umi_runtime_assert((float)$resumed['watchedseconds'] === 85.0,
        'Unique watched coverage must persist in PostgreSQL.');

    echo "UMI video runtime smoke test passed (activity, private file, progress API, overlap, pacing, resume and completion).\\n";
} finally {
    if ($DB->record_exists('course_modules', ['id' => $cmid])) {
        course_delete_module($cmid);
    } else if ($DB->record_exists('umivideo', ['id' => $activityid])) {
        umivideo_delete_instance($activityid);
    }
}
