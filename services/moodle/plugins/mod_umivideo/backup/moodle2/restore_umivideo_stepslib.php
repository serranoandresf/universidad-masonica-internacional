<?php
defined('MOODLE_INTERNAL') || die();

class restore_umivideo_activity_structure_step extends restore_activity_structure_step {
    protected function define_structure(): array {
        return $this->prepare_activity_structure([
            new restore_path_element('umivideo', '/activity/umivideo'),
        ]);
    }

    protected function process_umivideo($data): void {
        global $DB;
        $data = (object)$data;
        $oldid = $data->id;
        $data->course = $this->get_courseid();

        // Older backups may not contain the custom completion fields.
        if (!isset($data->completionpercent)) {
            $data->completionpercent = 90;
        }
        if (!isset($data->completionwatched)) {
            $data->completionwatched = 0;
        }

        $newid = $DB->insert_record('umivideo', $data);
        $this->apply_activity_instance($newid);
        $this->set_mapping('umivideo', $oldid, $newid, true);
    }

    protected function after_execute(): void {
        $this->add_related_files('mod_umivideo', 'intro', null);
        // Match the file area's old itemid to the restored activity's id mapping.
        $this->add_related_files('mod_umivideo', 'video', 'umivideo');
    }
}
