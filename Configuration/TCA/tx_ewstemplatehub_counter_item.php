<?php

return [
    'ctrl' => [
        'title' => 'LLL:EXT:ews_template_hub/Resources/Private/Language/locallang_ce.xlf:tx_ewstemplatehub_counter_item',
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
            'label' => 'LLL:EXT:ews_template_hub/Resources/Private/Language/locallang_ce.xlf:field.counter_label',
            'config' => [
                'type' => 'input',
                'size' => 50,
                'max' => 255,
                'required' => true,
            ],
        ],
        'tx_ewstemplatehub_counter_value' => [
            'label' => 'LLL:EXT:ews_template_hub/Resources/Private/Language/locallang_ce.xlf:field.counter_value',
            'config' => [
                'type' => 'input',
                'size' => 20,
                'max' => 20,
                'required' => true,
            ],
        ],
        'tx_ewstemplatehub_counter_prefix' => [
            'label' => 'LLL:EXT:ews_template_hub/Resources/Private/Language/locallang_ce.xlf:field.counter_prefix',
            'config' => [
                'type' => 'input',
                'size' => 10,
                'max' => 10,
            ],
        ],
        'tx_ewstemplatehub_counter_suffix' => [
            'label' => 'LLL:EXT:ews_template_hub/Resources/Private/Language/locallang_ce.xlf:field.counter_suffix',
            'config' => [
                'type' => 'input',
                'size' => 10,
                'max' => 10,
            ],
        ],
    ],
    'types' => [
        '0' => [
            'showitem' => 'header, tx_ewstemplatehub_counter_value, tx_ewstemplatehub_counter_prefix, tx_ewstemplatehub_counter_suffix',
        ],
    ],
];
