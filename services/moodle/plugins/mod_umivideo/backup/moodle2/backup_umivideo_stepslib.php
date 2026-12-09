<?php
defined('MOODLE_INTERNAL') || die();

class backup_umivideo_activity_structure_step extends backup_activity_structure_step {
    protected function define_structure(): backup_nested_element {
        $video = new backup_nested_element('umivideo', ['id'], [
            'course', 'name', 'intro', 'introformat', 'timemodified',
            'completionpercent', 'completionwatched',
        ]);
        $video->set_source_table('umivideo', ['id' => backup::VAR_ACTIVITYID]);
        $video->annotate_files('mod_umivideo', 'intro', null);
        // The video file area uses the activity instance id as its itemid.
        $video->annotate_files('mod_umivideo', 'video', 'id');
        return $this->prepare_activity_structure($video);
    }
}
