<?php

return [
    'ctrl' => [
        'title' => 'LLL:EXT:ews_template_hub/Resources/Private/Language/locallang_ce.xlf:tx_ewstemplatehub_testimonial_item',
        'label' => 'header',
        'tstamp' => 'tstamp',
        'crdate' => 'crdate',
        'sortby' => 'sorting',
        'delete' => 'deleted',
        'enablecolumns' => [
            'disabled' => 'hidden',
        ],
        'hideTable' => true,
        'security' => [
            'ignorePageTypeRestriction' => true,
        ],
    ],
    'columns' => [
        'tt_content_uid' => [
            'config' => [
                'type' => 'passthrough',
            ],
        ],
        'bodytext' => [
            'label' => 'LLL:EXT:ews_template_hub/Resources/Private/Language/locallang_ce.xlf:field.testimonial_quote',
            'config' => [
                'type' => 'text',
                'enableRichtext' => true,
                'rows' => 10,
            ],
        ],
        'header' => [
            'label' => 'LLL:EXT:ews_template_hub/Resources/Private/Language/locallang_ce.xlf:field.testimonial_name',
            'config' => [
                'type' => 'input',
                'size' => 50,
                'max' => 255,
                'required' => true,
            ],
        ],
        'subheader' => [
            'label' => 'LLL:EXT:ews_template_hub/Resources/Private/Language/locallang_ce.xlf:field.testimonial_role',
            'config' => [
                'type' => 'input',
                'size' => 50,
                'max' => 255,
            ],
        ],
        'image' => [
            'label' => 'LLL:EXT:ews_template_hub/Resources/Private/Language/locallang_ce.xlf:field.testimonial_avatar',
            'config' => [
                'type' => 'file',
                'maxitems' => 1,
                'allowed' => 'common-image-types',
            ],
        ],
    ],
    'types' => [
        '0' => [
            'showitem' => 'bodytext, header, subheader, image',
        ],
    ],
];
