<?php
$functions = [
    'local_course_api_get_courses' => [
        'classname'   => 'local_course_api_external',
        'methodname'  => 'get_courses',
        'classpath'   => 'local/course_api/externallib.php',
        'description' => 'Get courses by category ID',
        'type'        => 'read',
        'ajax'        => true,
    ],
];

$services = [
    'CourseCatalogueService' => [
        'functions' => ['local_course_api_get_courses'],
        'restrictedusers' => 0,
        'enabled' => 1,
    ],
];
