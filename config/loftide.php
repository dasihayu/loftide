<?php

return [
    'tagline' => 'Software and Creative Studio',
    'services' => 'Websites • UI/UX • Apps • Visual Design',
    'motto' => 'Turning ideas into digital experiences.',
    'email' => env('LOFTIDE_EMAIL', 'loftides@gmail.com'),
    'whatsapp_number' => env('LOFTIDE_WHATSAPP_NUMBER', '6285117116361'),
    'whatsapp_message' => env('LOFTIDE_WHATSAPP_MESSAGE', 'Hi Loftide team, I would like to discuss a project.'),
    'location' => env('LOFTIDE_LOCATION', 'Semarang, Indonesia'),
    'location_detail' => env('LOFTIDE_LOCATION_DETAIL', 'Serving clients worldwide · GMT+7 (WIB)'),
    'socials' => [
        'instagram' => env('LOFTIDE_INSTAGRAM_URL', 'https://instagram.com/loftidestudio'),
        'linkedin' => env('LOFTIDE_LINKEDIN_URL', 'https://linkedin.com/company/loftide-studio/'),
        'dribbble' => env('LOFTIDE_DRIBBBLE_URL', 'https://dribbble.com/loftide'),
        'github' => env('LOFTIDE_GITHUB_URL', 'https://github.com/loftide'),
    ],
    'seed_users' => [
        'admin' => [
            'name' => env('SEED_ADMIN_NAME'),
            'email' => env('SEED_ADMIN_EMAIL'),
            'password' => env('SEED_ADMIN_PASSWORD'),
        ],
        'cs_one' => [
            'name' => env('SEED_CS_ONE_NAME'),
            'email' => env('SEED_CS_ONE_EMAIL'),
            'password' => env('SEED_CS_ONE_PASSWORD'),
        ],
        'cs_two' => [
            'name' => env('SEED_CS_TWO_NAME'),
            'email' => env('SEED_CS_TWO_EMAIL'),
            'password' => env('SEED_CS_TWO_PASSWORD'),
        ],
    ],
];
