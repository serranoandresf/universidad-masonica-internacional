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
            'subdirs' => 0,
            'maxbytes' => $CFG->maxbytes,
            'maxfiles' => 1,
            'accepted_types' => ['.mp4', '.m4v', '.webm', '.ogv'],
        ]);
        $mform->addHelpButton('videofile', 'videofile', 'mod_umivideo');

        $this->standard_coursemodule_elements();
        $this->add_action_buttons();
    }

    /**
     * Add Moodle's native custom completion condition for unique video coverage.
     *
     * @return array
     */
    public function add_completion_rules(): array {
        $mform = $this->_form;
        $suffix = $this->get_suffix();

        $enabledname = 'completionwatchedenabled' . $suffix;
        $percentname = 'completionpercent' . $suffix;
        $groupname = 'completionwatchedgroup' . $suffix;

        $elements = [
            $mform->createElement('checkbox', $enabledname, '', get_string('completionwatched', 'mod_umivideo')),
            $mform->createElement('text', $percentname, '', ['size' => 5]),
        ];

        $mform->addGroup(
            $elements,
            $groupname,
            get_string('completionrulegroup', 'mod_umivideo'),
            [' '],
            false
        );
        $mform->setType($percentname, PARAM_INT);
        $mform->setDefault($percentname, 90);
        $mform->addRule($percentname, null, 'numeric', null, 'client');
        $mform->addHelpButton($groupname, 'completionpercent', 'mod_umivideo');
        $mform->hideIf($percentname, $enabledname, 'notchecked');

        return [$groupname];
    }

    /**
     * Moodle calls this during automatic-completion form validation.
     *
     * @param array $data
     * @return bool
     */
    public function completion_rule_enabled($data): bool {
        $suffix = $this->get_suffix();
        $enabledname = 'completionwatchedenabled' . $suffix;
        $percentname = 'completionpercent' . $suffix;
        $percent = (int)($data[$percentname] ?? 0);

        return !empty($data[$enabledname]) && $percent >= 1 && $percent <= 100;
    }

    /**
     * Pre-fill video files and the custom completion controls.
     *
     * @param array $defaultvalues
     */
    public function data_preprocessing(&$defaultvalues): void {
        parent::data_preprocessing($defaultvalues);

        $suffix = $this->get_suffix();
        $enabledname = 'completionwatchedenabled' . $suffix;
        $percentname = 'completionpercent' . $suffix;

        $defaultvalues[$enabledname] = !empty($defaultvalues['completionwatched']) ? 1 : 0;
        if (empty($defaultvalues[$percentname])) {
            $defaultvalues[$percentname] = !empty($defaultvalues['completionpercent'])
                ? (int)$defaultvalues['completionpercent']
                : 90;
        }

        if (empty($this->current->instance) || empty($this->current->coursemodule)) {
            return;
        }

        $context = context_module::instance($this->current->coursemodule);
        $draftid = file_get_submitted_draft_itemid('videofile');
        file_prepare_draft_area(
            $draftid,
            $context->id,
            'mod_umivideo',
            'video',
            (int)$this->current->instance,
            ['subdirs' => 0, 'maxfiles' => 1]
        );
        $defaultvalues['videofile'] = $draftid;
    }

    /**
     * Persist custom-rule values only while Moodle allows completion settings to change.
     *
     * @param stdClass $data
     */
    public function data_postprocessing($data): void {
        parent::data_postprocessing($data);

        if (empty($data->completionunlocked)) {
            return;
        }

        $suffix = $this->get_suffix();
        $enabledname = 'completionwatchedenabled' . $suffix;
        $completionname = 'completion' . $suffix;
        $automatic = !empty($data->{$completionname}) &&
            $data->{$completionname} == COMPLETION_TRACKING_AUTOMATIC;

        $percentname = 'completionpercent' . $suffix;
        $selectedpercent = (int)($data->{$percentname} ?? 90);

        if (empty($data->{$enabledname}) || !$automatic) {
            $data->completionwatched = 0;
            $data->completionpercent = 90;
            return;
        }

        $data->completionwatched = 1;
        $data->completionpercent = min(100, max(1, $selectedpercent));
    }

    public function validation($data, $files): array {
        $errors = parent::validation($data, $files);
        $suffix = $this->get_suffix();
        $enabledname = 'completionwatchedenabled' . $suffix;
        $percentname = 'completionpercent' . $suffix;

        if (!empty($data[$enabledname])) {
            $percent = (int)($data[$percentname] ?? 0);
            if ($percent < 1 || $percent > 100) {
                $errors[$percentname] = get_string('invalidcompletionpercent', 'mod_umivideo');
            }
        }

        return $errors;
    }
}
