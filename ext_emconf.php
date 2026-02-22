<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'EWS Template Hub',
    'description' => 'Backend module to browse and activate design templates for your TYPO3 site.',
    'category' => 'module',
    'author' => 'Andreas',
    'author_company' => 'EWS',
    'state' => 'beta',
    'version' => '0.4.0',
    'constraints' => [
        'depends' => [
            'typo3' => '13.0.0-13.99.99',
        ],
        'conflicts' => [],
        'suggests' => [],
    ],
];
