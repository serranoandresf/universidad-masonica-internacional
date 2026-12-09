<?php
require_once(__DIR__ . '/../../../config.php');
$id = required_param('id', PARAM_INT);
$course = get_course($id);
require_course_login($course);
$PAGE->set_url('/mod/umivideo/index.php', ['id' => $id]);
$PAGE->set_title(get_string('modulenameplural', 'mod_umivideo'));
$PAGE->set_heading(format_string($course->fullname));
$items = [];
foreach (get_fast_modinfo($course)->get_instances_of('umivideo') as $cm) {
 if ($cm->uservisible) {
  $items[] = html_writer::link(new moodle_url('/mod/umivideo/view.php', ['id' => $cm->id]),
   format_string($cm->name));
 }
}
echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('modulenameplural', 'mod_umivideo'));
echo $items ? html_writer::alist($items) : $OUTPUT->notification(get_string('noactivities', 'mod_umivideo'), 'info');
echo $OUTPUT->footer();
