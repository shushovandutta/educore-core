<?php

function educore_register_taxonomy()
{

    register_taxonomy('subject', ['course', 'lesson'], [
        'label' => 'Subjects',
        'hierarchical' => true,
        'show_ui' => true,
    ]);

    register_taxonomy('class', ['course'], [
        'label' => 'Classes',
        'hierarchical' => true,
        'show_ui' => true,
    ]);


    register_taxonomy('board', ['course'], [
        'label' => 'Boards',
        'hierarchical' => true,
        'show_ui' => true,
    ]);
}