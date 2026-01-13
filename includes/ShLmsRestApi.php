<?php

namespace Shohan\ShLms;

if (!defined("ABSPATH")) {
    exit;
}

class ShLmsRestApi
{
    use App\Traits\Singleton;

    public function init()
    {
        add_action("rest_api_init", array($this, "register_routes"));
    }

    public function register_routes()
    {
        register_rest_route("sh-lms/v1", "/course/(?P<id>\d+)", array(
            "methods" => "GET",
            "callback" => array($this, "get_course"),
            'permission_callback' => '__return_true'
        ));
    }

    public function get_course($request)
    {
        $course_id = absint($request["id"]);
        $course = get_post($course_id);
        if (!$course || $course->post_type !== 'course') {
            return new \WP_Error('course_not_found', __('Course not found.', 'sh-lms'), array('status' => 404));
        }

        $course_data = [
            "course" => [
                "id" => $course_id,
                "title" => $course->post_title,
                'chapters' => []
            ]
        ];
        $chapters = get_post_meta($course_id, 'chaperts', true);


        if (!empty($chapters) && is_array($chapters)) {
            $temp_id = 0;
            foreach ($chapters as $chapter_id) {
                $chapter_id = absint($chapter_id);
                if (!$chapter_id) {
                    continue;
                }
                $temp_id++;
                $chapter_data = [
                    'id' => $temp_id,
                    'title' => get_the_title($chapter_id),
                    'videos' => []
                ];

                if (function_exists('have_rows') && have_rows('lesson', $chapter_id)) {
                    $id = 0;
                    while (have_rows('lesson', $chapter_id)) {
                        the_row();
                        $id++;
                        $title = get_sub_field('title');
                        $duration = get_sub_field('duration');

                        $lesson_data = [
                            'id' => $id,
                            'title' => $title,
                            'duration' => $duration
                        ];
                        $chapter_data['videos'][] = $lesson_data;
                    }
                }
                $course_data['course']['chapters'][] = $chapter_data;
            }
        }

        return rest_ensure_response($course_data);
    }
}
