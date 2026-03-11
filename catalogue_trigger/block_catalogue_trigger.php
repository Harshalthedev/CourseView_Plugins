<?php
class block_catalogue_trigger extends block_base {
    public function init() {
        $this->title = "Course Catalogue";
    }
    public function get_content() {
        if ($this->content !== null) {
                return $this->content;
        }

        $this->content = new stdClass;
        $rawtext = '{course_catalogue}';

        // This line forces Moodle to run all active filters on the string
        $this->content->text = format_text($rawtext, FORMAT_HTML, ['context' => $this->context]);

        return $this->content;
    }
}
