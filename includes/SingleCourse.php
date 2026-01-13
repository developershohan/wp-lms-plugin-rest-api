<?php

namespace Shohan\ShLms;

if (!defined("ABSPATH")) {
    exit("");
}

class SingleCourse
{
    use App\Traits\Singleton;

    public function init()
    {
        add_filter('single_template', array($this, 'single_course_template'));
    }

    public function single_course_template($template)
    {
        if (is_singular('course')) {
            $plugin_template = SH_LMS_PATH . 'single-course.php';
            if (file_exists($plugin_template)) {
                return $plugin_template;
            }
        }
        return $template;
    }
}
