<?php

namespace Shohan\ShLms;

if (!defined("ABSPATH")) {
    exit;
}

class ShLmsShortcode
{
    use App\Traits\Singleton;
    public function init()
    {
        add_shortcode('sh-lms-courses', [$this, 'courseslist']);
    }

    public function courseslist($atts)
    {

        $atts = shortcode_atts([
            'type' => '',
            'per_page' => 10,
            'orderby' => 'date',
            'order' => 'DESC'
        ], $atts);

        $args = [
            'post_type' => 'course',
            'posts_per_page' => intval($atts['per_page']),
            'orderby' => sanitize_text_field($atts['orderby']),
            'order' => strtoupper(sanitize_text_field($atts['order'])),
        ];

        $type = sanitize_title($atts['type']);
        if (!empty($type)) {
            $args['tax_query'] = [
                [
                    'taxonomy' => 'course-type',
                    'field'    => 'slug',
                    'terms'    => $type,
                ],
            ];
        }

        $query = new \WP_Query($args);




        ob_start();
        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();

                 ?>
                 <a href="<?php echo get_permalink(get_the_ID()); ?>"> <?php echo get_the_title(get_the_ID()); ?></a>
                 <?php 
            }
        } else {
            return "<p>No courses found.</p>";
        }
        wp_reset_postdata();
        return ob_get_clean();
    }
}
