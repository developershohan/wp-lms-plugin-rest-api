<?php

namespace Shohan\ShLms;

if (! defined("ABSPATH")) exit;



class ShLmsPlayer
{
    use App\Traits\Singleton;

    public function init()
    {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_player_scripts'));
    }

    public function enqueue_player_scripts()
    {
        if (!is_singular('course')) {
            return;
        }

        wp_enqueue_style('sh-lms-google-fonts', '//fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap', [], null);
        wp_enqueue_style('sh-lms-fontawesome', '//cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', [], '6.4.0');
        wp_enqueue_style('sh-lms-highlight-css', '//cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/styles/atom-one-dark.min.css', [], '11.9.0');
        wp_enqueue_style('sh-lms-player-css', SH_LMS_URL . 'assets/style.css', [], SH_LMS_VERSION);


        wp_enqueue_script('sh-lms-tailwind', '//cdn.tailwindcss.com', [], null, false);
        wp_enqueue_script('sh-lms-highlight-js', '//cdnjs.cloudflare.com/ajax/libs/highlight.js/11.9.0/highlight.min.js', [], '11.9.0', false);
        wp_enqueue_script('sh-lms-player-js', SH_LMS_URL . 'assets/course-player.js', [], SH_LMS_VERSION, true);


        $course_id = get_the_ID();
        $api_url = rest_url('sh-lms/v1/course/' . $course_id);
        $progress_url = rest_url('sh-lms/v1/progress/' . $course_id);

        wp_localize_script('sh-lms-player-js', 'shLmsPlayer', array(
            'apiUrl' => $api_url,
            'courseId' => $course_id,
            'progressUrl' => $progress_url,
            'restNonce' => wp_create_nonce('wp_rest')
        ));
        wp_enqueue_script('sh-lms-alpine-js', '//unpkg.com/alpinejs@3.x.x/dist/cdn.min.js', ['sh-lms-player-js'], '3.x.x', true);
    }
}
