<?php

declare(strict_types=1);

$site = [
    'brand' => 'Demetre Zhuzhiashvili Portfolio',
    'tagline' => 'PHP Developer Portfolio',
    'email' => 'demetrezhuzhiashvili0@gmail.com',
    'phone' => '+995 571 036 818',
    'location' => 'Tbilisi, Georgia',
    'hero' => [
        'eyebrow' => 'Responsive PHP Portfolio',
        'headline' => 'Building clean, dynamic websites with PHP and modern frontend styling.',
        'description' => 'This portfolio is powered by reusable PHP data structures, dynamic page rendering, and a fully responsive layout that looks polished on desktop, tablet, and mobile.',
        'primaryCta' => [
            'label' => 'View Projects',
            'href' => '?page=projects',
        ],
        'secondaryCta' => [
            'label' => 'Contact Me',
            'href' => '?page=contact',
        ],
        'stats' => [
            ['value' => '3', 'label' => 'Completed Projects'],
            ['value' => '3', 'label' => 'Core Technologies'],
            ['value' => '100%', 'label' => 'Responsive Layout'],
        ],
    ],
    'pages' => [
        'home' => ['title' => 'Home', 'nav' => 'Home'],
        'about' => ['title' => 'About Me', 'nav' => 'About'],
        'projects' => ['title' => 'Projects', 'nav' => 'Projects'],
        'contact' => ['title' => 'Contact', 'nav' => 'Contact'],
    ],
    'about' => [
        'intro' => 'I am a developer who enjoys turning ideas into fast, user-friendly web experiences. My focus is on writing organized PHP code, creating practical UI layouts, and building projects that work smoothly across devices.',
        'details' => [
            'I use PHP to create maintainable, reusable website structures.',
            'I care about responsive design, accessibility, and clear user journeys.',
            'I enjoy blending backend logic with modern frontend presentation.',
        ],
        'skills' => [
            'PHP',
            'HTML',
            'CSS',
            'Responsive Web Design',
            'Git',
            'UI/UX Thinking',
        ],
        'experience' => [
            [
                'title' => 'Dynamic Website Development',
                'period' => '2025 - Present',
                'description' => 'Creating multi-page sites, reusable components, and form-based features using PHP.',
            ],
            [
                'title' => 'Frontend Styling and Layout',
                'period' => '2025 - Present',
                'description' => 'Designing responsive interfaces with clean typography, spacing systems, and mobile-first structure.',
            ],
        ],
    ],
    'projects' => [
        [
            'title' => 'website for hospital',
            'stack' => ['PHP'],
            'summary' => 'A website for anyone to make an appointment.',
            'link' => 'https://github.com/niinni-ts/mico.git',
        ],
        [
            'title' => 'hotel website',
            'stack' => ['html', 'CSS'],
            'summary' => 'A website where anyone can book a hotel room of their choise.',
            'link' => 'https://github.com/Bettee13/bon-hotels',
        ],
        [
            'title' => 'Q&A website',
            'stack' => ['PHP', 'HTML', 'CSS'],
            'summary' => 'A website to answer all your questions about anything.',
            'link' => 'https://github.com/Bettee13/QA.git',
        ],
    ],
    'contact' => [
        'heading' => 'Let’s build something great together.',
        'description' => 'Use the contact form to send a message. The form is processed with PHP and saves messages locally for review.',
    ],
    'resume' => [
        'label' => 'Download Resume',
        'path' => 'assets/resume/CV/cv.txt',
    ],
];