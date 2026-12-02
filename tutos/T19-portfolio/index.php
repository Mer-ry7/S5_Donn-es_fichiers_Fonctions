<?php

// Skills
$skills = [
    'HTML5',
    'CSS3',
    'Pitching'
];


// Projects
$projets = [
    [
        'id' => '1',
        'titre' => 'SkillProof',
        'description' => 'A platform where people with real skills but no diploma take practical tests, 
         earn a verified certificate, and get found by companies.',
        'status' => 'In progress',
        'technologies' => 'HTML, CSS, JavaScript',
        'color' => 'bleu'
    ],

    [
        'id' => '2',
        'titre' => 'DABAFIX',
        'description' => 'An on-demand platform for verified artisans and home repairs, 
         with fixed prices shown upfront and live tracking.',
        'status' => 'Finished',
        'technologies' => 'HTML, CSS, JavaScript',
        'color' => 'rose'
    ]
];

require 'index-template.php';