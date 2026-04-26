<?php

function educore_add_roles()
{

    add_role('teacher', 'Teacher', [
        'read' => true,
        'edit_posts'   => true,
        'upload_files' => true,
    ]);

    add_role('student', 'Student', [
        'read' => true,
    ]);
}