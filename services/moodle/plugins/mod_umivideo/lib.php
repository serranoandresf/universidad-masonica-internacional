<?php
defined('MOODLE_INTERNAL') || die();

/**
 * Create a UMI video activity.
 *
 * @param stdClass $data
 * @param moodleform_mod|null $mform
 * @return int
 */
function umivideo_add_instance($data, $mform = null): int {
    global $DB;

    $enabled = !empty($data->completionwatched);
    $percent = $enabled ? min(100, max(1, (int)($data->completionpercent ?? 90))) : 90;

    $id = $DB->insert_record('umivideo', (object)[
        'course' => $data->course,
        'name' => $data->name,
        'intro' => $data->intro ?? '',
        'introformat' => $data->introformat ?? FORMAT_HTML,
        'completionpercent' => $percent,
        'completionwatched' => $enabled ? 1 : 0,
        'timemodified' => time(),
    ]);

    $context = context_module::instance($data->coursemodule);
    file_save_draft_area_files(
        $data->videofile ?? 0,
        $context->id,
        'mod_umivideo',
        'video',
        $id,
        ['subdirs' => 0, 'maxfiles' => 1]
    );

    return $id;
}

/**
 * Update a UMI video activity.
 *
 * @param stdClass $data
 * @param moodleform_mod $mform
 * @return bool
 */
function umivideo_update_instance($data, $mform): bool {
    global $DB;

    $id = (int)$data->instance;
    $enabled = !empty($data->completionwatched);
    $percent = $enabled ? min(100, max(1, (int)($data->completionpercent ?? 90))) : 90;

    $DB->update_record('umivideo', (object)[
        'id' => $id,
        'name' => $data->name,
        'intro' => $data->intro ?? '',
        'introformat' => $data->introformat ?? FORMAT_HTML,
        'completionpercent' => $percent,
        'completionwatched' => $enabled ? 1 : 0,
        'timemodified' => time(),
    ]);

    $context = context_module::instance($data->coursemodule);
    $oldfile = \mod_umivideo\local\video::get_file($context, $id);
    $oldhash = $oldfile ? $oldfile->get_contenthash() : null;

    file_save_draft_area_files(
        $data->videofile ?? 0,
        $context->id,
        'mod_umivideo',
        'video',
        $id,
        ['subdirs' => 0, 'maxfiles' => 1]
    );

    $newfile = \mod_umivideo\local\video::get_file($context, $id);
    $newhash = $newfile ? $newfile->get_contenthash() : null;
    if ($oldhash !== $newhash) {
        // A replacement video has a different timeline; discard stale coverage and resume data.
        umivideo_reset_progress($id);
    }

    return true;
}

/**
 * Clear stale playback data after the activity's video content changes.
 *
 * @param int $activityid
 * @return void
 */
function umivideo_reset_progress(int $activityid): void {
    global $DB;

    $userids = $DB->get_fieldset_select(
        'umivideo_progress',
        'userid',
        'umivideoid = :id',
        ['id' => $activityid]
    );
    $progressids = $DB->get_fieldset_select(
        'umivideo_progress',
        'id',
        'umivideoid = :id',
        ['id' => $activityid]
    );

    if ($progressids) {
        list($insql, $params) = $DB->get_in_or_equal($progressids, SQL_PARAMS_NAMED);
        $DB->delete_records_select('umivideo_segment', "progressid {$insql}", $params);
    }
    $DB->delete_records('umivideo_progress', ['umivideoid' => $activityid]);

    // Let Moodle recalculate completion for learners whose old video coverage was removed.
    $cm = get_coursemodule_from_instance('umivideo', $activityid, 0, false, IGNORE_MISSING);
    if ($cm && $userids && $cm->completion == COMPLETION_TRACKING_AUTOMATIC) {
        $course = get_course($cm->course);
        $completion = new completion_info($course);
        if ($completion->is_enabled($cm)) {
            foreach (array_unique($userids) as $userid) {
                // Re-evaluate in both directions because a different media file may invalidate completion.
                $completion->update_state($cm, COMPLETION_UNKNOWN, (int)$userid);
            }
        }
    }
}

/**
 * Delete an activity and all personal progress records.
 *
 * @param int $id
 * @return bool
 */
function umivideo_delete_instance($id): bool {
    global $DB;

    if (!$DB->get_record('umivideo', ['id' => $id])) {
        return false;
    }

    $progressids = $DB->get_fieldset_select(
        'umivideo_progress',
        'id',
        'umivideoid = :id',
        ['id' => $id]
    );
    if ($progressids) {
        list($insql, $params) = $DB->get_in_or_equal($progressids, SQL_PARAMS_NAMED);
        $DB->delete_records_select('umivideo_segment', "progressid {$insql}", $params);
    }

    $DB->delete_records('umivideo_progress', ['umivideoid' => $id]);

    $cm = get_coursemodule_from_instance('umivideo', $id, 0, false, IGNORE_MISSING);
    if ($cm) {
        get_file_storage()->delete_area_files(
            context_module::instance($cm->id)->id,
            'mod_umivideo',
            'video',
            $id
        );
    }

    $DB->delete_records('umivideo', ['id' => $id]);
    return true;
}

/**
 * Activity feature support.
 *
 * @param string $feature
 * @return bool|null
 */
function umivideo_supports(string $feature): ?bool {
    switch ($feature) {
        case FEATURE_MOD_INTRO:
        case FEATURE_SHOW_DESCRIPTION:
        case FEATURE_BACKUP_MOODLE2:
        case FEATURE_COMPLETION_HAS_RULES:
            return true;
        default:
            return null;
    }
}

/**
 * Provide cached module information, including the custom completion rule.
 *
 * @param stdClass $coursemodule
 * @return cached_cm_info|false
 */
function umivideo_get_coursemodule_info($coursemodule) {
    global $DB;

    $activity = $DB->get_record('umivideo', ['id' => $coursemodule->instance]);
    if (!$activity) {
        return false;
    }

    $info = new cached_cm_info();
    $info->name = $activity->name;

    if ($coursemodule->showdescription) {
        $info->content = format_module_intro('umivideo', $activity, $coursemodule->id, false);
    }

    if ($coursemodule->completion == COMPLETION_TRACKING_AUTOMATIC) {
        $info->customdata['customcompletionrules']['completionwatched'] = (int)$activity->completionwatched;
        $info->customdata['customcompletionrules']['completionpercent'] = (int)$activity->completionpercent;
    }

    return $info;
}

/**
 * Human-readable description of active custom completion rules.
 *
 * @param cm_info|stdClass $cm
 * @return array
 */
function umivideo_get_completion_active_rule_descriptions($cm): array {
    if (empty($cm->customdata['customcompletionrules']) ||
        $cm->completion != COMPLETION_TRACKING_AUTOMATIC) {
        return [];
    }

    $rules = $cm->customdata['customcompletionrules'];
    if (empty($rules['completionwatched'])) {
        return [];
    }

    return [get_string('completionpercentdesc', 'mod_umivideo', (int)$rules['completionpercent'])];
}

/**
 * Serve the private video after checking login and activity capability.
 *
 * @param stdClass $course
 * @param stdClass $cm
 * @param context $context
 * @param string $filearea
 * @param array $args
 * @param bool $forcedownload
 * @param array $options
 * @return void|bool
 */
function umivideo_pluginfile(
    $course,
    $cm,
    $context,
    string $filearea,
    array $args,
    bool $forcedownload,
    array $options = []
) {
    if ($context->contextlevel !== CONTEXT_MODULE || $filearea !== 'video') {
        return false;
    }

    require_login($course, false, $cm);
    require_capability('mod/umivideo:view', $context);

    $itemid = (int)array_shift($args);
    if ($itemid !== (int)$cm->instance || empty($args)) {
        return false;
    }

    $filename = array_pop($args);
    $filepath = empty($args) ? '/' : '/' . implode('/', $args) . '/';
    $file = get_file_storage()->get_file(
        $context->id,
        'mod_umivideo',
        'video',
        $itemid,
        $filepath,
        $filename
    );

    if (!$file || $file->is_directory()) {
        return false;
    }

    send_stored_file($file, 0, 0, false, $options);
}

/**
 * Evaluate Moodle's custom automatic-completion condition.
 *
 * @param stdClass $course
 * @param stdClass $cm
 * @param int $userid
 * @param int $type
 * @return bool|int
 */
function umivideo_get_completion_state($course, $cm, $userid, $type) {
    global $DB;

    $activity = $DB->get_record('umivideo', ['id' => $cm->instance], '*', IGNORE_MISSING);
    if (!$activity || empty($activity->completionwatched)) {
        return $type;
    }

    $progress = $DB->get_record('umivideo_progress', [
        'umivideoid' => $activity->id,
        'userid' => $userid,
    ]);

    if (!$progress || $progress->duration <= 0) {
        return false;
    }

    $required = (float)$progress->duration * ((int)$activity->completionpercent / 100);
    return (float)$progress->watchedseconds >= $required;
}
