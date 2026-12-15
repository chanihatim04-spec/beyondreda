<?php

return [
    'beyondreda' => [
        'whatsapp' => env('BEYONDREDA_WHATSAPP_URL', 'https://wa.me/212646657541'),
        'email' => env('BEYONDREDA_SUPPORT_EMAIL', 'proreda15@gmail.com'),
        'instagram' => env('BEYONDREDA_INSTAGRAM_URL', 'https://www.instagram.com/beyondreda/'),
    ],

    'meta' => [
        // Meta Pixel (dataset "REDA CHARAKA PLAY NET"). Set META_PIXEL_ID= (empty) in .env to disable.
        'pixel_id' => env('META_PIXEL_ID', '726402279032461'),
    ],
];
