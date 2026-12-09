<?php
namespace mod_umivideo\external;
defined('MOODLE_INTERNAL') || die();

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;
use mod_umivideo\local\progress as calculator;
use mod_umivideo\local\video;

class record_progress extends external_api {
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'cmid' => new external_value(PARAM_INT, 'Course module ID'),
            'startseconds' => new external_value(PARAM_FLOAT, 'Interval start'),
            'endseconds' => new external_value(PARAM_FLOAT, 'Interval end'),
            'resumeat' => new external_value(PARAM_FLOAT, 'Current playback position'),
            'duration' => new external_value(PARAM_FLOAT, 'Media duration'),
        ]);
    }

    public static function execute(int $cmid, float $startseconds, float $endseconds,
            float $resumeat, float $duration): array {
        global $DB, $USER;

        $params = self::validate_parameters(self::execute_parameters(), [
            'cmid' => $cmid,
            'startseconds' => $startseconds,
            'endseconds' => $endseconds,
            'resumeat' => $resumeat,
            'duration' => $duration,
        ]);

        $cm = get_coursemodule_from_id('umivideo', $params['cmid'], 0, false, MUST_EXIST);
        $course = get_course($cm->course);
        require_login($course, false, $cm);
        $context = \context_module::instance($cm->id);
        self::validate_context($context);
        require_capability('mod/umivideo:view', $context);

        $activity = $DB->get_record('umivideo', ['id' => $cm->instance], '*', MUST_EXIST);
        if (!video::get_file($context, (int)$activity->id)) {
            throw new \moodle_exception('novideo', 'mod_umivideo');
        }
        if (!is_finite($params['duration']) || $params['duration'] < 1 || $params['duration'] > 86400) {
            throw new \invalid_parameter_exception('Invalid media duration.');
        }

        $lockfactory = \core\lock\lock_config::get_lock_factory('mod_umivideo');
        $lock = $lockfactory->get_lock('progress_' . $activity->id . '_' . $USER->id, 10);
        if (!$lock) {
            throw new \moodle_exception('progresslock', 'mod_umivideo');
        }

        try {
            $transaction = $DB->start_delegated_transaction();
            $progress = $DB->get_record('umivideo_progress', [
                'umivideoid' => $activity->id,
                'userid' => $USER->id,
            ]);
            $firstreport = !$progress;
            $lastmodified = $firstreport ? time() : (int)$progress->timemodified;

            if (!$progress) {
                $progress = (object)[
                    'umivideoid' => $activity->id,
                    'userid' => $USER->id,
                    'resumeat' => 0,
                    'duration' => $params['duration'],
                    'watchedseconds' => 0,
                    'timecreated' => time(),
                    'timemodified' => time(),
                ];
                $progress->id = $DB->insert_record('umivideo_progress', $progress);
            }

            $media = (float)$progress->duration;
            if ($media <= 0) {
                $media = (float)$params['duration'];
            }
            if (!is_finite($params['resumeat'])) {
                throw new \invalid_parameter_exception('Invalid resume position.');
            }
            $progress->duration = $media;
            $progress->resumeat = max(0.0, min($media, (float)$params['resumeat']));

            $start = (float)$params['startseconds'];
            $end = (float)$params['endseconds'];
            $valid = is_finite($start) && is_finite($end) && $end > $start &&
                ($end - $start) <= 20.0 && $start >= 0 && $end <= $media + 0.5;

            $rows = $DB->get_records('umivideo_segment', ['progressid' => $progress->id], 'startseconds ASC');
            $previouscoverage = calculator::total_seconds(array_map(
                static function($row) {
                    return [(float)$row->startseconds, (float)$row->endseconds];
                },
                array_values($rows)
            ));
            $ranges = calculator::merge_intervals($rows, $valid ? $start : 0.0, $valid ? $end : 0.0, $media);
            $candidatecoverage = calculator::total_seconds($ranges);
            $elapsedseconds = max(0, time() - $lastmodified);

            if (!calculator::accepts_new_coverage(
                $previouscoverage,
                $candidatecoverage,
                $elapsedseconds,
                $firstreport
            )) {
                // Discard a burst of reported coverage that exceeds elapsed server time.
                $ranges = calculator::merge_intervals($rows, 0.0, 0.0, $media);
            }
            $progress->timemodified = time();

            $DB->delete_records('umivideo_segment', ['progressid' => $progress->id]);
            foreach ($ranges as $range) {
                $DB->insert_record('umivideo_segment', (object)[
                    'progressid' => $progress->id,
                    'startseconds' => round($range[0], 2),
                    'endseconds' => round($range[1], 2),
                ]);
            }

            $progress->watchedseconds = calculator::total_seconds($ranges);
            $DB->update_record('umivideo_progress', $progress);

            $percent = $media > 0 ? min(100.0, $progress->watchedseconds / $media * 100.0) : 0.0;
            $completed = !empty($activity->completionwatched) &&
                calculator::has_met_threshold(
                    (float)$progress->watchedseconds,
                    $media,
                    (int)$activity->completionpercent
                );

            // Notify Moodle's completion engine so it re-evaluates the custom rule.
            $completion = new \completion_info($course);
            if ($completion->is_enabled($cm) && !empty($activity->completionwatched)) {
                $completion->update_state($cm, COMPLETION_COMPLETE, $USER->id);
            }

            $transaction->allow_commit();

            return [
                'resumeat' => (float)$progress->resumeat,
                'duration' => $media,
                'watchedseconds' => (float)$progress->watchedseconds,
                'watchedpercent' => round($percent, 2),
                'completed' => $completed,
                'completionpercent' => (int)$activity->completionpercent,
            ];
        } finally {
            $lock->release();
        }
    }

    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'resumeat' => new external_value(PARAM_FLOAT, 'Saved resume position'),
            'duration' => new external_value(PARAM_FLOAT, 'Media duration'),
            'watchedseconds' => new external_value(PARAM_FLOAT, 'Unique watched seconds'),
            'watchedpercent' => new external_value(PARAM_FLOAT, 'Unique watched percentage'),
            'completed' => new external_value(PARAM_BOOL, 'Completion state'),
            'completionpercent' => new external_value(PARAM_INT, 'Completion threshold'),
        ]);
    }
}
