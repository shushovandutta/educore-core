<?php

function educore_register_acf_fields()
{

    if (!function_exists('acf_add_local_field_group')) return;

    /*
    |--------------------------------------------------------------------------
    | COURSE FIELDS
    |--------------------------------------------------------------------------
    */

    acf_add_local_field_group([
        'key' => 'group_course_fields',
        'title' => 'Course Details',
        'fields' => [

            // BASIC INFO
            [
                'key' => 'field_course_subtitle',
                'label' => 'Subtitle',
                'name' => 'subtitle',
                'type' => 'text',
            ],

            [
                'key' => 'field_course_description',
                'label' => 'Short Description',
                'name' => 'short_description',
                'type' => 'textarea',
            ],

            [
                'key' => 'field_course_thumbnail',
                'label' => 'Course Thumbnail',
                'name' => 'thumbnail',
                'type' => 'image',
                'return_format' => 'url'
            ],

            // PRICING
            [
                'key' => 'field_course_price',
                'label' => 'Price',
                'name' => 'price',
                'type' => 'number',
            ],

            // DURATION
            [
                'key' => 'field_course_duration',
                'label' => 'Duration (months)',
                'name' => 'duration',
                'type' => 'number',
            ],

            // LEVEL
            [
                'key' => 'field_course_level',
                'label' => 'Level',
                'name' => 'level',
                'type' => 'select',
                'choices' => [
                    'beginner' => 'Beginner',
                    'intermediate' => 'Intermediate',
                    'advanced' => 'Advanced',
                ]
            ],

            // STATUS
            [
                'key' => 'field_course_status',
                'label' => 'Course Status',
                'name' => 'course_status',
                'type' => 'select',
                'choices' => [
                    'draft' => 'Draft',
                    'published' => 'Published',
                ],
                'default_value' => 'draft'
            ],

            // FEATURE FLAGS (future ready)
            [
                'key' => 'field_course_has_exam',
                'label' => 'Has Final Exam?',
                'name' => 'has_exam',
                'type' => 'true_false',
                'ui' => 1,
            ],

            [
                'key' => 'field_course_has_assignment',
                'label' => 'Has Assignments?',
                'name' => 'has_assignment',
                'type' => 'true_false',
                'ui' => 1,
            ],

        ],

        'location' => [[
            [
                'param' => 'post_type',
                'operator' => '==',
                'value' => 'course',
            ],
        ]],
    ]);



    /*
    |--------------------------------------------------------------------------
    | LESSON FIELDS
    |--------------------------------------------------------------------------
    */

    acf_add_local_field_group([
        'key' => 'group_lesson_fields',
        'title' => 'Lesson Details',
        'fields' => [

            // RELATION
            [
                'key' => 'field_lesson_course',
                'label' => 'Course',
                'name' => 'course_id',
                'type' => 'post_object',
                'post_type' => ['course'],
                'return_format' => 'id',
                'required' => 1
            ],

            [
                'key' => 'field_lesson_subject',
                'label' => 'Subject',
                'name' => 'subject_id',
                'type' => 'taxonomy',
                'taxonomy' => 'subject',
                'field_type' => 'select',
                'return_format' => 'id',
                'required' => 1
            ],

            // CONTENT
            [
                'key' => 'field_lesson_video',
                'label' => 'Video URL',
                'name' => 'video_url',
                'type' => 'url',
            ],

            [
                'key' => 'field_lesson_notes',
                'label' => 'Notes',
                'name' => 'notes',
                'type' => 'file',
                'return_format' => 'url'
            ],

            [
                'key' => 'field_lesson_content',
                'label' => 'Lesson Content',
                'name' => 'lesson_content',
                'type' => 'wysiwyg',
            ],

            // ORDERING
            [
                'key' => 'field_lesson_order',
                'label' => 'Lesson Order',
                'name' => 'lesson_order',
                'type' => 'number',
            ],

            // FREE / LOCK
            [
                'key' => 'field_lesson_is_free',
                'label' => 'Free Preview?',
                'name' => 'is_free',
                'type' => 'true_false',
                'ui' => 1,
            ],

        ],

        'location' => [[
            [
                'param' => 'post_type',
                'operator' => '==',
                'value' => 'lesson',
            ],
        ]],
    ]);


    #Course mapping (Multiple course) in the Woocommerce Product
    acf_add_local_field_group([
        'key' => 'group_product_courses',
        'title' => 'Course Mapping',
        'fields' => [

            [
                'key' => 'field_product_courses',
                'label' => 'Select Courses',
                'name' => 'courses',
                'type' => 'relationship', // safe for free ACF
                'post_type' => ['course'],
                'return_format' => 'id',
            ],

        ],
        'location' => [[
            [
                'param' => 'post_type',
                'operator' => '==',
                'value' => 'product',
            ],
        ]],
    ]);


    # Discount field in the Courses 
    acf_add_local_field_group([
        'key' => 'group_product_pricing',
        'title' => 'Pricing Options',
        'fields' => [

            [
                'key' => 'field_discount_type',
                'label' => 'Discount Type',
                'name' => 'discount_type',
                'type' => 'select',
                'choices' => [
                    'none' => 'No Discount',
                    'percentage' => 'Percentage',
                    'fixed' => 'Fixed Amount',
                ],
                'default_value' => 'none'
            ],

            [
                'key' => 'field_discount_value',
                'label' => 'Discount Value',
                'name' => 'discount_value',
                'type' => 'number',
            ],

        ],
        'location' => [[
            [
                'param' => 'post_type',
                'operator' => '==',
                'value' => 'product',
            ],
        ]],
    ]);


    # Add Teacher to a Course
    acf_add_local_field_group([
        'key' => 'group_course_teacher',
        'title' => 'Course Teacher',
        'fields' => [

            [
                'key' => 'field_course_teacher',
                'label' => 'Assign Teacher',
                'name' => 'teacher_id',
                'type' => 'user',
                'role' => ['teacher'],
                'return_format' => 'id',
                'required' => 1
            ],

        ],
        'location' => [[
            [
                'param' => 'post_type',
                'operator' => '==',
                'value' => 'course',
            ],
        ]],
    ]);

}