<?php
defined('MOODLE_INTERNAL') || die();
require_once($CFG->dirroot . '/course/moodleform_mod.php');

class mod_umivideo_mod_form extends moodleform_mod {
    public function definition(): void {
        global $CFG;
        $mform = $this->_form;
        $mform->addElement('text', 'name', get_string('activityname', 'mod_umivideo'), ['size' => 64]);
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', null, 'required', null, 'client');
        $this->standard_intro_elements(get_string('moduleintro'));
        $mform->addElement('filemanager', 'videofile', get_string('videofile', 'mod_umivideo'), null, [
            'subdirs' => 0, 'maxbytes' => $CFG->maxbytes, 'maxfiles' => 1,
            'accepted_types' => ['.mp4', '.m4v', '.webm', '.ogv'],
        ]);
        $mform->addHelpButton('videofile', 'videofile', 'mod_umivideo');
        $mform->addElement('text', 'completionpercent', get_string('completionpercent', 'mod_umivideo'), ['size' => 5]);
        $mform->setType('completionpercent', PARAM_INT);
        $mform->setDefault('completionpercent', 90);
        $mform->addRule('completionpercent', null, 'numeric', null, 'client');
        $mform->addHelpButton('completionpercent', 'completionpercent', 'mod_umivideo');
        $mform->addElement('advcheckbox', 'completionwatched', get_string('completionwatched', 'mod_umivideo'));
        $mform->setDefault('completionwatched', 0);
        $this->standard_coursemodule_elements();
        $this->add_action_buttons();
    }

    public function data_preprocessing(&$defaultvalues): void {
        if (empty($this->current->instance) || empty($this->current->coursemodule)) {
            return;
        }
        $context = context_module::instance($this->current->coursemodule);
        $draftid = file_get_submitted_draft_itemid('videofile');
        file_prepare_draft_area($draftid, $context->id, 'mod_umivideo', 'video',
            (int)$this->current->instance, ['subdirs' => 0, 'maxfiles' => 1]);
        $defaultvalues['videofile'] = $draftid;
    }

    public function validation($data, $files): array {
        $errors = parent::validation($data, $files);
        $percent = (int)($data['completionpercent'] ?? 90);
        if ($percent < 1 || $percent > 100) {
            $errors['completionpercent'] = get_string('invalidcompletionpercent', 'mod_umivideo');
        }
        return $errors;
    }
}
