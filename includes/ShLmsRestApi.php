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

        register_rest_route("sh-lms/v1", "/progress/(?P<id>\d+)", array(
            "methods" => "GET",
            "callback" => array($this, "get_progress"),
            "permission_callback" => array($this, "require_logged_in")
        ));

        register_rest_route("sh-lms/v1", "/progress/(?P<id>\d+)", array(
            "methods" => "POST",
            "callback" => array($this, "save_progress"),
            "permission_callback" => array($this, "require_logged_in")
        ));
    }

    public function require_logged_in()
    {
        return is_user_logged_in();
    }

    public function get_course($request)
    {
        $course_id = absint($request["id"]);
        $course = get_post($course_id);
        if (!$course || $course->post_type !== 'course') {
            return new WP_Error('course_not_found', __('Course not found.', 'sh-lms'), array('status' => 404));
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
     
            foreach ($chapters as $chapter_id) {
                $chapter_id = absint($chapter_id);
                if (!$chapter_id) {
                    continue;
                }
 
                $chapter_data = [
                    'id' => $chapter_id,
                    'title' => get_the_title($chapter_id),
                    'videos' => []
                ];

                if (function_exists('have_rows') && have_rows('lesson', $chapter_id)) {
                    $id = 0;
                    while (have_rows('lesson', $chapter_id)) {
                        the_row();
                        $id++;
                        $lesson_uid = $chapter_id . '-' . $id;
                        $title = get_sub_field('title');
                        $duration = get_sub_field('duration');
                        $content_type = get_sub_field('content_type');
                        $video_type = get_sub_field('video_type');
                        $video_url = get_sub_field('video_url');
                        $content = get_sub_field('content');
                        $resource_url = get_sub_field('resource_url');

                        $has_download = !empty($resource_url);

                        $lesson_data = [
                            'id' => $lesson_uid,
                            'number' => $id,
                            'title' => $title,
                            'duration' => $duration,
                            'contentType' => $content_type,
                            'videoType' => $video_type,
                            'videoUrl' => $video_url,
                            'content' => $content,
                            'resourceUrl' => $resource_url,
                            'hasDownload' => $has_download
                        ];
                        $chapter_data['videos'][] = $lesson_data;
                    }
                }
                $course_data['course']['chapters'][] = $chapter_data;
            }
        }

        return rest_ensure_response($course_data);
    }

    public function get_progress($request)
    {
        $course_id = absint($request["id"]);
        if (!$course_id) {
            return new WP_Error('invalid_course_id', __('Invalid course ID.', 'sh-lms'), array('status' => 400));
        }

        $user_id = get_current_user_id();
        $meta_key = 'sh_lms_progress_' . $course_id;
        $progress = get_user_meta($user_id, $meta_key, true);

        if (empty($progress) || !is_array($progress)) {
            return rest_ensure_response(array('videoId' => null));
        }

        return rest_ensure_response($progress);
    }

    public function save_progress($request)
    {
        $course_id = absint($request["id"]);
        if (!$course_id) {
            return new WP_Error('invalid_course_id', __('Invalid course ID.', 'sh-lms'), array('status' => 400));
        }

        $video_id = sanitize_text_field($request->get_param('videoId'));
        if (empty($video_id)) {
            return new WP_Error('invalid_video_id', __('Invalid video ID.', 'sh-lms'), array('status' => 400));
        }

        $user_id = get_current_user_id();
        $meta_key = 'sh_lms_progress_' . $course_id;
        $progress = array(
            'videoId' => $video_id,
            'updatedAt' => time()
        );

        update_user_meta($user_id, $meta_key, $progress);

        return rest_ensure_response($progress);
    }
}


