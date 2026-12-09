<?php
namespace mod_umivideo\completion;

defined('MOODLE_INTERNAL') || die();

use core_completion\activity_custom_completion;

/**
 * Moodle 5.3 custom completion rule for unique watched video coverage.
 */
class custom_completion extends activity_custom_completion {
    /**
     * Return the state of the unique video-coverage rule.
     *
     * @param string $rule The completion rule.
     * @return int
     */
    public function get_state(string $rule): int {
        global $DB;

        $this->validate_rule($rule);

        $activity = $DB->get_record(
            'umivideo',
            ['id' => $this->cm->instance],
            'id, completionpercent, completionwatched',
            MUST_EXIST
        );

        if (empty($activity->completionwatched)) {
            return COMPLETION_INCOMPLETE;
        }

        $progress = $DB->get_record('umivideo_progress', [
            'umivideoid' => $activity->id,
            'userid' => $this->userid,
        ]);

        if (!$progress || (float)$progress->duration <= 0) {
            return COMPLETION_INCOMPLETE;
        }

        return \mod_umivideo\local\progress::has_met_threshold(
            (float)$progress->watchedseconds,
            (float)$progress->duration,
            (int)$activity->completionpercent
        ) ? COMPLETION_COMPLETE : COMPLETION_INCOMPLETE;
    }

    /**
     * List the custom rules defined by this activity.
     *
     * @return array
     */
    public static function get_defined_custom_rules(): array {
        return ['completionwatched'];
    }

    /**
     * Return the user-facing descriptions for active custom rules.
     *
     * @return array
     */
    public function get_custom_rule_descriptions(): array {
        $rules = (array)$this->cm->get_custom_data();
        $percent = (int)($rules['customcompletionrules']['completionwatched'] ?? 90);

        return [
            'completionwatched' => get_string('completionpercentdesc', 'mod_umivideo', $percent),
        ];
    }

    /**
     * Return the display order for custom completion rules.
     *
     * @return array
     */
    public function get_sort_order(): array {
        return ['completionwatched'];
    }
}
