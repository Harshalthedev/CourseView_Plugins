<?php
defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . "/externallib.php");
// Required to use the same logic as your courseviewer block.
require_once($CFG->dirroot . '/course/classes/external/course_summary_exporter.php');

class local_course_api_external extends external_api {

    public static function get_courses_parameters() {
        return new external_function_parameters([
            'categoryid' => new external_value(PARAM_INT, 'Category ID', VALUE_DEFAULT, 0)
        ]);
    }

    public static function get_courses($categoryid) {
        global $DB, $CFG, $OUTPUT;

        // 1. Validate parameters.
        $params = self::validate_parameters(self::get_courses_parameters(), ['categoryid' => $categoryid]);

        // 2. Validate Context.
        // Using system context allows the web service to fetch course metadata globally.
        $context = context_system::instance();
        self::validate_context($context);

        $conditions = ['visible' => 1];
        if ($params['categoryid'] > 0) {
            $conditions['category'] = $params['categoryid'];
        }

        $courses = $DB->get_records('course', $conditions, 'fullname ASC');
        $result = [];

        foreach ($courses as $course) {
            // Skip the site (frontpage) course.
            if ($course->id == SITEID) {
                continue;
            }

            // 3. Get Course Image.
            // Using the exporter logic from your block_courseviewer plugin.
            $imageurl = \core_course\external\course_summary_exporter::get_course_image($course);

            // 4. Fallback Logic.
            // If no image is found, use the default Moodle course icon.
            if ($imageurl === false || empty($imageurl)) {
                $imageurl = $OUTPUT->image_url('course', 'moodle')->out(false);
            }

            $result[] = [
                'id'       => $course->id,
                'fullname' => format_string($course->fullname),
                // Strip tags and shorten to prevent layout breaking as seen in your screenshots.
                'summary'  => shorten_text(strip_tags($course->summary), 150),
                'viewurl'  => $CFG->wwwroot . '/course/view.php?id=' . $course->id,
                'image'    => $imageurl
            ];
        }

        return $result;
    }

    public static function get_courses_returns() {
        return new external_multiple_structure(
            new external_single_structure([
                'id'       => new external_value(PARAM_INT, 'ID'),
                'fullname' => new external_value(PARAM_TEXT, 'Name'),
                'summary'  => new external_value(PARAM_RAW, 'Summary'),
                'viewurl'  => new external_value(PARAM_URL, 'URL'),
                'image'    => new external_value(PARAM_URL, 'Image URL')
            ])
        );
    }
}
