<?php

get_header();

the_title();
$post_id = get_the_ID();

$chapters = get_post_meta(get_the_ID(), 'chaperts', true);


if (!empty($chapters) && is_array($chapters)) {
    foreach ($chapters as $chapter_id) {
        $chapter_id = absint($chapter_id);
        if (!$chapter_id) {
            continue;
        }
        echo '<h3>' . esc_html(get_the_title($chapter_id)) . '</h3>';
        $id = 0;
        while(have_rows('lesson', $chapter_id)) {
            the_row();
            $id++;
            $content = get_sub_field('title');
            $duration = get_sub_field('duration');
            echo '<p>' . esc_html($content) . '</p>';
            echo '<p>' . esc_html($duration) . '</p>';
        }
    }
}




get_footer();
