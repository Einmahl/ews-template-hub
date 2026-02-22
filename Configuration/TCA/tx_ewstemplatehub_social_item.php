<?php

return [
    'ctrl' => [
        'title' => 'LLL:EXT:ews_template_hub/Resources/Private/Language/locallang_ce.xlf:tx_ewstemplatehub_social_item',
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
            'label' => 'LLL:EXT:ews_template_hub/Resources/Private/Language/locallang_ce.xlf:field.social_platform_name',
            'config' => [
                'type' => 'input',
                'size' => 50,
                'max' => 255,
                'required' => true,
            ],
        ],
        'header_link' => [
            'label' => 'LLL:EXT:ews_template_hub/Resources/Private/Language/locallang_ce.xlf:field.social_url',
            'config' => [
                'type' => 'link',
            ],
        ],
        'tx_ewstemplatehub_social_platform' => [
            'label' => 'LLL:EXT:ews_template_hub/Resources/Private/Language/locallang_ce.xlf:field.social_platform',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => 'Facebook', 'value' => 'facebook'],
                    ['label' => 'Instagram', 'value' => 'instagram'],
                    ['label' => 'Twitter / X', 'value' => 'twitter'],
                    ['label' => 'LinkedIn', 'value' => 'linkedin'],
                    ['label' => 'YouTube', 'value' => 'youtube'],
                    ['label' => 'TikTok', 'value' => 'tiktok'],
                    ['label' => 'GitHub', 'value' => 'github'],
                    ['label' => 'Xing', 'value' => 'xing'],
                    ['label' => 'E-Mail', 'value' => 'email'],
                    ['label' => 'Website', 'value' => 'website'],
                ],
                'default' => 'website',
            ],
        ],
    ],
    'types' => [
        '0' => [
            'showitem' => 'tx_ewstemplatehub_social_platform, header, header_link',
        ],
    ],
];
