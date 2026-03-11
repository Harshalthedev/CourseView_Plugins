define(['jquery', 'core/ajax', 'core/templates', 'core/notification'], function($, Ajax, Templates, Notification) {
    "use strict";

    return {
        init: function() {
            var filterSelect = $('#course-category-filter');
            var displayArea = $('#course-display-area');

            var fetchCourses = function(catId) {
                displayArea.html('<div class="spinner-border text-primary" role="status"></div>');

                Ajax.call([{
                    methodname: 'local_course_api_get_courses',
                    args: { categoryid: parseInt(catId) }
                }])[0].done(function(data) {
                    Templates.render('theme_coursecatelogue/course_card', {courses: data})
                        .then(function(html, js) {
                            Templates.replaceNodeContents(displayArea, html, js);
                        }).fail(Notification.exception);
                }).fail(function(ex) {
                    displayArea.html('<p class="text-danger">Failed to load courses.</p>');
                    Notification.exception(ex);
                });
            };

            fetchCourses(0); // Initial load

            filterSelect.on('change', function() {
                fetchCourses($(this).val());
            });
        }
    };
});
