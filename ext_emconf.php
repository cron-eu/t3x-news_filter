<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'Filter for news',
    'description' => 'Filter news by categories, tags and time',
    'category' => 'fe',
    'author' => 'Georg Ringer',
    'author_email' => 'mail@ringer.it',
    'state' => 'beta',
    'version' => '2.3.0',
    'constraints' => [
        'depends' => [
            'typo3' => '12.5.0-13.4.99',
            'news' => '12.0.0-13.99.99',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
];
