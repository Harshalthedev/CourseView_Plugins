<?php

class filter_coursecategory extends moodle_text_filter {
    public function filter($text, array $options = array()) {
        if (strpos($text, '{course_catalogue}') === false) {
            return $text;
        }

        global $DB, $PAGE;

        // Fetch categories for the select box
        $categories = $DB->get_records('course_categories', null, 'name ASC', 'id, name');

        $html = '<div class="catalogue-wrapper mb-4">';
        $html .= '<select id="course-category-filter" class="form-control mb-4 custom-select">';
        $html .= '<option value="0">Show All Categories</option>';
        foreach ($categories as $cat) {
            $html .= '<option value="'.$cat->id.'">'.s($cat->name).'</option>';
        }
        $html .= '</select>';
        $html .= '<div id="course-display-area"><div class="spinner-border text-primary"></div></div>';
        $html .= '</div>';



        // Directly point to the source file to bypass routing issues
        $jsurl = $CFG->wwwroot . '/filter/coursecategory/amd/src/main.js';
        $PAGE->requires->js_amd_inline("
                require(['$jsurl'], function(Main) {
                        if (Main && typeof Main.init === 'function') {
                                Main.init();
                        }
                });
        ");
        return str_replace('{course_catalogue}', $html, $text);
    }
}
