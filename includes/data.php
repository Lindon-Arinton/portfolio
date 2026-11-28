<?php
// ---------------------------------------------------------------------------
// Site content — edit these arrays to update the portfolio.
// Items marked TODO are placeholders; replace them with your real details.
// ---------------------------------------------------------------------------

$site = [
    'name'     => 'Lindon Arinton',
    'role'     => 'App/Web Developer',
    // Cycled by the typing effect in the hero.
    'roles'    => ['App Developer', 'Web Developer', 'UI Designer'],
    // Floating tags around the hero photo.
    'stack'    => ['PHP', 'CodeIgniter 4', 'MySQL'],
    'tagline'  => 'Crafting exceptional digital experiences through user-centered design',
    'intro'    => "I am a passionate App and Web Developer with [X]
     years of experience building scalable, high-performing digital products.
      My core stack includes [JavaScript / TypeScript, React, Node.js, Python, php], 
      and I specialize in bridging the gap between sleek UI/UX design and rock-solid backend architecture. Whether launching cross-platform mobile apps or optimizing web conversion rates, I focus on writing clean, maintainable code that solves real user problems. When I’m not pushing code, you can find me [mention a hobby, e.g., exploring open-source projects or hiking].",
    'hero_img' => 'assets/img/hero.png',

    'email'    => 'donarinton@gmail.com',

    // TODO: paste your Web3Forms access key here (free at https://web3forms.com).
    // The contact form emails messages to the address you register the key with.
    // This key is meant to be public, so it's fine in the page source.
    'web3forms_key' => '',

    // TODO: your real profile links.
    'socials'  => [
        'GitHub'   => 'https://github.com/Lindon-Arinton',
    ],
];

$nav = [
    'about'      => 'About',
    'experience' => 'Experience',
    'projects'   => 'Projects',
    'process'    => 'Process',
    'services'   => 'Services',
    'contact'    => 'Contact',
];

$skills = [
    ['icon' => 'figma',   'title' => 'UI Design',     'text' => 'Creating beautiful, intuitive interfaces'],
    ['icon' => 'users',   'title' => 'User Research', 'text' => 'Understanding user needs and behaviors'],
    ['icon' => 'layers',  'title' => 'Prototyping',   'text' => 'Building interactive prototypes'],
    ['icon' => 'palette', 'title' => 'Visual Design', 'text' => 'Crafting cohesive design systems'],
];

$tools = ['Figma', 'Lucid', 'Vscode', 'Canva'];

// TODO: replace with your real roles.
$experience = [
    ['period' => 'Present', 'role' => 'Student Dev',          'company' => 'Matabungkay National Highschool', 'text' => 'Created a Centralized School and Document Management System using PHP with CI4 framework and MySQL as database'],
];

// TODO: replace with your real case studies. Set 'image' to a file in
// assets/img (e.g. 'assets/img/project-1.png') and 'link' to the case study.
$projects = [
    ['title' => 'Capstone',   'category' => 'Customized Web App',    'text' => 'A Centralized School And Document Management System', 'image' => 'assets/img/acadocs.png', 'link' => 'https://acadocs.site', 'tone' => 'violet'],
    ['title' => 'Clearance System',   'category' => 'Customized Web App',  'text' => 'A customized clearance and grade tracking for specific school.', 'image' => 'assets/img/clearance.jpg', 'link' => '#', 'tone' => 'cyan'],
];

$process = [
    ['icon' => 'search',    'title' => 'Discover', 'text' => 'Research users, goals, and constraints through interviews and analysis.'],
    ['icon' => 'lightbulb', 'title' => 'Define',   'text' => 'Synthesize insights into clear problems, personas, and user flows.'],
    ['icon' => 'pen-tool',  'title' => 'Design',   'text' => 'Explore ideas from wireframes to high-fidelity, interactive prototypes.'],
    ['icon' => 'check',     'title' => 'Validate', 'text' => 'Test with real users, iterate on feedback, and hand off to developers.'],
];

$services = [
    ['icon' => 'monitor',    'title' => 'Web Design',           'text' => 'Responsive websites and web apps that look great on every screen.'],
    ['icon' => 'smartphone', 'title' => 'Mobile App Design',    'text' => 'Intuitive iOS and Android interfaces built around real user needs.'],
    ['icon' => 'users',      'title' => 'UX Research & Audits', 'text' => 'Usability testing and heuristic reviews to uncover friction.'],
    ['icon' => 'layers',     'title' => 'Design Systems',       'text' => 'Scalable component libraries that keep products consistent.'],
];
