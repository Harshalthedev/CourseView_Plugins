 <?php
// This function forces Moodle to include your CSS file in the page head
// function theme_coursecatelogue_before_standard_html_head() {
// //     global $CFG;
// //     $css_path = $CFG->wwwroot . '/theme/coursecatelogue/style/custom.css';
// //     return '<link rel="stylesheet" type="text/css" href="' . $css_path . '">';
//  } 


 function theme_coursecatalogue_get_precompiled_css() {
    global $CFG;
    return file_get_contents($CFG->dirroot . '/theme/coursecatelogue/style/custom.css');
}