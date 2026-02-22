<?php

return [
    'ctrl' => [
        'title' => 'LLL:EXT:ews_template_hub/Resources/Private/Language/locallang_ce.xlf:tx_ewstemplatehub_carousel_item',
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
        'header' => [
            'label' => 'LLL:EXT:ews_template_hub/Resources/Private/Language/locallang_ce.xlf:field.header',
            'config' => [
                'type' => 'input',
                'size' => 50,
                'max' => 255,
                'required' => true,
            ],
        ],
        'bodytext' => [
            'label' => 'LLL:EXT:ews_template_hub/Resources/Private/Language/locallang_ce.xlf:field.bodytext',
            'config' => [
                'type' => 'text',
                'enableRichtext' => true,
                'rows' => 10,
            ],
        ],
        'image' => [
            'label' => 'LLL:EXT:ews_template_hub/Resources/Private/Language/locallang_ce.xlf:field.image',
            'config' => [
                'type' => 'file',
                'maxitems' => 1,
                'allowed' => 'common-image-types',
            ],
        ],
        'header_link' => [
            'label' => 'LLL:EXT:ews_template_hub/Resources/Private/Language/locallang_ce.xlf:field.link',
            'config' => [
                'type' => 'link',
            ],
        ],
    ],
    'types' => [
        '0' => [
            'showitem' => 'header, bodytext, image, header_link',
        ],
    ],
];
