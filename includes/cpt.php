<?php

function educore_register_cpt()
{

    register_post_type('course', [
        'labels' => [
            'name' => 'Courses',
            'singular_name' => 'Course',
            'add_new' => 'Add Course',
            'add_new_item' => 'Add New Course',
            'edit_item' => 'Edit Course',
            'new_item' => 'New Course',
            'view_item' => 'View Course',
            'search_items' => 'Search Courses',
            'not_found' => 'No courses found',
        ],
        'public' => false,
        'show_ui' => true,
        'supports' => ['title', 'editor', 'thumbnail'],
        'capability_type' => ['course', 'courses'],
        'map_meta_cap' => true,
        'capabilities' => ['create_posts' => 'do_not_allow']

    ]);

    register_post_type('lesson', [
        'labels' => [
            'name' => 'Lessons',
            'singular_name' => 'Lesson',
            'add_new' => 'Add Lesson',
            'add_new_item' => 'Add New Lesson',
            'edit_item' => 'Edit Lesson',
            'new_item' => 'New Lesson',
        ],
        'public' => false,
        'show_ui' => true,
        'supports' => ['title', 'editor'],
        'capability_type' => 'lesson',
        'map_meta_cap' => true,

        'capabilities' => [
            'edit_post' => 'edit_lesson',
            'edit_posts' => 'edit_lessons',
            'publish_posts' => 'publish_lessons',
            'read_post' => 'read_lesson',
        ],
    ]);
}