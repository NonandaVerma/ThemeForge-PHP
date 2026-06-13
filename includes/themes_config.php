<?php

$USERS = [
    'admin' => [
        'username' => 'admin',
        'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
        'display_name'  => 'Admin User',
        'role'          => 'Administrator',
    ],
    'student' => [
        'username' => 'student',
        'password_hash' => password_hash('pass1234', PASSWORD_DEFAULT),
        'display_name'  => 'Student Demo',
        'role'          => 'Student',
    ],
];

$THEMES = [
    'midnight-navy' => [
        'id'           => 'midnight-navy',
        'name'         => 'Midnight Navy',
        'font_heading' => 'Archivo Black',
        'font_body'    => 'Archivo',
        'swatches'     => ['#1B2A4A', '#E8C49A', '#B0BAC9'],
        'font_label'   => 'Archivo Black',
    ],
    'crimson-editorial' => [
        'id'           => 'crimson-editorial',
        'name'         => 'Crimson Editorial',
        'font_heading' => 'Times New Roman',
        'font_body'    => 'Georgia',
        'swatches'     => ['#A82828', '#EFD3C8', '#D45C5C'],
        'font_label'   => 'Times New Roman',
    ],
    'forest-sage' => [
        'id'           => 'forest-sage',
        'name'         => 'Forest Sage',
        'font_heading' => 'Playfair Display',
        'font_body'    => 'Source Serif Pro',
        'swatches'     => ['#2D5016', '#C8E6C9', '#7CB342'],
        'font_label'   => 'Playfair Display',
    ],
    'golden-dusk' => [
        'id'           => 'golden-dusk',
        'name'         => 'Golden Dusk',
        'font_heading' => 'Raleway',
        'font_body'    => 'Lato',
        'swatches'     => ['#7C5C1E', '#F5E6C8', '#D4A042'],
        'font_label'   => 'Raleway',
    ],
    'violet-deco' => [
        'id'           => 'violet-deco',
        'name'         => 'Violet Deco',
        'font_heading' => 'Josefin Sans',
        'font_body'    => 'Nunito',
        'swatches'     => ['#4A1A6E', '#E8D5F5', '#9B59B6'],
        'font_label'   => 'Josefin Sans',
    ],
    'coral-warmth' => [
        'id'           => 'coral-warmth',
        'name'         => 'Coral Warmth',
        'font_heading' => 'Poppins',
        'font_body'    => 'Poppins',
        'swatches'     => ['#C94040', '#FAD6C8', '#F4845F'],
        'font_label'   => 'Poppins',
    ],
];
