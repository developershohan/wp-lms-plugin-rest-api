<?php

namespace Shohan\ShLms;

if (!defined("ABSPATH")) {
    exit;
}

class shLmsCpt
{

    use App\Traits\Singleton;

    public function init(){
        add_action('init', array($this, 'register_course_cpt'));
        add_action('init', array($this, 'register_chapter_cpt'));
        add_action('init', array($this, 'register_course_type_taxonomy'));
    }

    public function register_course_cpt()
    {
        $labels = array(
            'name'                  => __('Courses', 'sh-lms'),
            'singular_name'         => __('Course', 'sh-lms'),
            'menu_name'             => __('Courses', 'sh-lms'),
            'name_admin_bar'        => __('Course', 'sh-lms'),
            'add_new'               => __('Add New', 'sh-lms'),
            'add_new_item'          => __('Add New Course', 'sh-lms'),
            'new_item'              => __('New Course', 'sh-lms'),
            'edit_item'             => __('Edit Course', 'sh-lms'),
            'view_item'             => __('View Course', 'sh-lms'),
            'all_items'             => __('All Courses', 'sh-lms'),
            'search_items'          => __('Search Courses', 'sh-lms'),
            'parent_item_colon'     => __('Parent Courses:', 'sh-lms'),
            'not_found'             => __('No courses found.', 'sh-lms'),
            'not_found_in_trash'    => __('No courses found in Trash.', 'sh-lms'),
            'featured_image'        => __('Course Cover Image', 'sh-lms'),
            'set_featured_image'    => __('Set course cover image', 'sh-lms'),
            'remove_featured_image' => __('Remove course cover image', 'sh-lms'),
            'use_featured_image'    => __('Use as course cover image', 'sh-lms'),
            'archives'              => __('Course Archives', 'sh-lms'),
            'insert_into_item'      => __('Insert into course', 'sh-lms'),
            'uploaded_to_this_item' => __('Uploaded to this course', 'sh-lms'),
            'filter_items_list'     => __('Filter courses list', 'sh-lms'),
            'items_list_navigation' => __('Courses list navigation', 'sh-lms'),
            'items_list'            => __('Courses list', 'sh-lms'),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'has_archive'        => true,
            'show_in_rest'       => true,
            'menu_icon'          => 'dashicons-welcome-learn-more',
            'rewrite'            => array('slug' => 'courses'),
            'supports'           => array('title', 'thumbnail', ),
        );

        register_post_type('course', $args);
    }

    public function register_course_type_taxonomy()
    {
        $labels = array(
            'name'              => __('Course Types', 'sh-lms'),
            'singular_name'     => __('Course Type', 'sh-lms'),
            'search_items'      => __('Search Course Types', 'sh-lms'),
            'all_items'         => __('All Course Types', 'sh-lms'),
            'parent_item'       => __('Parent Course Type', 'sh-lms'),
            'parent_item_colon' => __('Parent Course Type:', 'sh-lms'),
            'edit_item'         => __('Edit Course Type', 'sh-lms'),
            'update_item'       => __('Update Course Type', 'sh-lms'),
            'add_new_item'      => __('Add New Course Type', 'sh-lms'),
            'new_item_name'     => __('New Course Type Name', 'sh-lms'),
            'menu_name'         => __('Course Types', 'sh-lms'),
        );

        $args = array(
            'labels'            => $labels,
            'hierarchical'      => false,
            'show_admin_column' => true,
            'show_in_rest'      => true,
            'rewrite'           => array('slug' => 'course-type'),
        );

        register_taxonomy('course-type', array('course'), $args);
    }

    public function register_chapter_cpt()
    {
        $labels = array(
            'name'                  => __('Chapters', 'sh-lms'),
            'singular_name'         => __('Chapter', 'sh-lms'),
            'menu_name'             => __('Chapters', 'sh-lms'),
            'name_admin_bar'        => __('Chapter', 'sh-lms'),
            'add_new'               => __('Add New', 'sh-lms'),
            'add_new_item'          => __('Add New Chapter', 'sh-lms'),
            'new_item'              => __('New Chapter', 'sh-lms'),
            'edit_item'             => __('Edit Chapter', 'sh-lms'),
            'view_item'             => __('View Chapter', 'sh-lms'),
            'all_items'             => __('All Chapters', 'sh-lms'),
            'search_items'          => __('Search Chapters', 'sh-lms'),
            'parent_item_colon'     => __('Parent Chapters:', 'sh-lms'),
            'not_found'             => __('No chapters found.', 'sh-lms'),
            'not_found_in_trash'    => __('No chapters found in Trash.', 'sh-lms'),
            'featured_image'        => __('Chapter Cover Image', 'sh-lms'),
            'set_featured_image'    => __('Set chapter cover image', 'sh-lms'),
            'remove_featured_image' => __('Remove chapter cover image', 'sh-lms'),
            'use_featured_image'    => __('Use as chapter cover image', 'sh-lms'),
            'archives'              => __('Chapter Archives', 'sh-lms'),
            'insert_into_item'      => __('Insert into chapter', 'sh-lms'),
            'uploaded_to_this_item' => __('Uploaded to this chapter', 'sh-lms'),
            'filter_items_list'     => __('Filter chapters list', 'sh-lms'),
            'items_list_navigation' => __('Chapters list navigation', 'sh-lms'),
            'items_list'            => __('Chapters list', 'sh-lms'),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'has_archive'        => true,
            'show_in_rest'       => false,
            'menu_icon'          => 'dashicons-book-alt',
            'rewrite'            => array('slug' => 'chapters'),
            'supports'           => array('title', 'thumbnail'),
        );

        register_post_type('chapter', $args);
    }
}
