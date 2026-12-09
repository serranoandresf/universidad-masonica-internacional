<?php
require_once(__DIR__ . '/../../../config.php');
$id = required_param('id', PARAM_INT);
$cm = get_coursemodule_from_id('umivideo', $id, 0, false, MUST_EXIST);
$course = get_course($cm->course);
$activity = $DB->get_record('umivideo', ['id' => $cm->instance], '*', MUST_EXIST);
$context = context_module::instance($cm->id);
require_login($course, false, $cm);
require_capability('mod/umivideo:view', $context);
$PAGE->set_url('/mod/umivideo/view.php', ['id' => $cm->id]);
$PAGE->set_title(format_string($activity->name));
$PAGE->set_heading(format_string($course->fullname));
$PAGE->set_context($context);
$PAGE->add_body_class('path-mod-umivideo');
$PAGE->requires->js_call_amd('mod_umivideo/player', 'init', [$cm->id]);
echo $OUTPUT->header();
echo $OUTPUT->heading(format_string($activity->name));
echo format_module_intro('umivideo', $activity, $cm->id);
echo html_writer::start_div('umi-video-activity');
echo html_writer::tag('video', '', [
 'id' => 'umi-video-player', 'class' => 'umi-video-player',
 'controls' => 'controls', 'playsinline' => 'playsinline', 'preload' => 'metadata',
 'aria-label' => get_string('videoplayer', 'mod_umivideo'),
]);
echo html_writer::start_div('umi-video-progress');
echo html_writer::tag('progress', '', ['id' => 'umi-video-progressbar', 'max' => 100, 'value' => 0]);
echo html_writer::tag('span', get_string('loadingprogress', 'mod_umivideo'), [
 'id' => 'umi-video-progresslabel', 'role' => 'status', 'aria-live' => 'polite',
]);
echo html_writer::end_div();
echo html_writer::div(get_string('trackingnotice', 'mod_umivideo'), 'alert alert-info');
echo html_writer::end_div();
echo $OUTPUT->footer();
