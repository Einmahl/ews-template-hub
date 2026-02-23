<?php

defined('TYPO3') or die();

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

$ll = 'LLL:EXT:ews_template_hub/Resources/Private/Language/locallang_ce.xlf:';

// ---------------------------------------------------------------------------
// Frame/Wrapper fields (shared across ALL custom CEs)
// ---------------------------------------------------------------------------
$frameFields = [
    'tx_ewstemplatehub_frame_bg' => [
        'label' => $ll . 'field.frame_bg',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => $ll . 'field.frame_bg.none', 'value' => 'none'],
                ['label' => $ll . 'field.frame_bg.light', 'value' => 'light'],
                ['label' => $ll . 'field.frame_bg.dark', 'value' => 'dark'],
                ['label' => $ll . 'field.frame_bg.primary', 'value' => 'primary'],
                ['label' => $ll . 'field.frame_bg.accent', 'value' => 'accent'],
            ],
            'default' => 'none',
        ],
    ],
    'tx_ewstemplatehub_frame_width' => [
        'label' => $ll . 'field.frame_width',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => $ll . 'field.frame_width.container', 'value' => 'container'],
                ['label' => $ll . 'field.frame_width.full', 'value' => 'full'],
            ],
            'default' => 'container',
        ],
    ],
    'tx_ewstemplatehub_frame_spacing' => [
        'label' => $ll . 'field.frame_spacing',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => $ll . 'field.frame_spacing.none', 'value' => 'none'],
                ['label' => $ll . 'field.frame_spacing.small', 'value' => 'small'],
                ['label' => $ll . 'field.frame_spacing.medium', 'value' => 'medium'],
                ['label' => $ll . 'field.frame_spacing.large', 'value' => 'large'],
            ],
            'default' => 'medium',
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $frameFields);

// Register CType group for the New Content Element wizard
ExtensionManagementUtility::addTcaSelectItemGroup(
    'tt_content',
    'CType',
    'ews',
    $ll . 'ctype.group.ews',
);

// Frame palette (reused in every CE showitem)
$GLOBALS['TCA']['tt_content']['palettes']['ewsFrame'] = [
    'label' => $ll . 'palette.frame',
    'showitem' => 'tx_ewstemplatehub_frame_bg, tx_ewstemplatehub_frame_width, tx_ewstemplatehub_frame_spacing',
];

// ---------------------------------------------------------------------------
// Accordion
// ---------------------------------------------------------------------------
ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => $ll . 'ctype.accordion',
        'value' => 'ewstemplates_accordion',
        'icon' => 'content-text',
        'group' => 'ews',
    ]
);

$accordionColumns = [
    'tx_ewstemplatehub_accordion_items' => [
        'label' => $ll . 'field.accordion_items',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_ewstemplatehub_accordion_item',
            'foreign_field' => 'tt_content_uid',
            'foreign_sortby' => 'sorting',
            'maxitems' => 99,
            'appearance' => [
                'collapseAll' => true,
                'expandSingle' => true,
                'useSortable' => true,
                'enabledControls' => [
                    'dragdrop' => true,
                    'new' => true,
                    'delete' => true,
                    'hide' => true,
                    'info' => true,
                ],
                'showNewRecordLink' => true,
                'newRecordLinkTitle' => $ll . 'field.accordion_items.add',
            ],
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $accordionColumns);

$GLOBALS['TCA']['tt_content']['types']['ewstemplates_accordion'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            header;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_formlabel,
            tx_ewstemplatehub_accordion_items,
        --div--;' . $ll . 'tab.frame,
            --palette--;;ewsFrame,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
    ',
    'columnsOverrides' => [
        'header' => [
            'config' => [
                'required' => false,
            ],
        ],
    ],
];

// ---------------------------------------------------------------------------
// Tabs
// ---------------------------------------------------------------------------
ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => $ll . 'ctype.tabs',
        'value' => 'ewstemplates_tabs',
        'icon' => 'content-header',
        'group' => 'ews',
    ]
);

$tabColumns = [
    'tx_ewstemplatehub_tab_items' => [
        'label' => $ll . 'field.tab_items',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_ewstemplatehub_tab_item',
            'foreign_field' => 'tt_content_uid',
            'foreign_sortby' => 'sorting',
            'maxitems' => 99,
            'appearance' => [
                'collapseAll' => true,
                'expandSingle' => true,
                'useSortable' => true,
                'enabledControls' => [
                    'dragdrop' => true,
                    'new' => true,
                    'delete' => true,
                    'hide' => true,
                    'info' => true,
                ],
                'showNewRecordLink' => true,
                'newRecordLinkTitle' => $ll . 'field.tab_items.add',
            ],
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $tabColumns);

$GLOBALS['TCA']['tt_content']['types']['ewstemplates_tabs'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            header;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_formlabel,
            tx_ewstemplatehub_tab_items,
        --div--;' . $ll . 'tab.frame,
            --palette--;;ewsFrame,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
    ',
    'columnsOverrides' => [
        'header' => [
            'config' => [
                'required' => false,
            ],
        ],
    ],
];

// ---------------------------------------------------------------------------
// Hero Section
// ---------------------------------------------------------------------------
ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => $ll . 'ctype.hero',
        'value' => 'ewstemplates_hero',
        'icon' => 'content-textpic',
        'group' => 'ews',
    ]
);

$heroColumns = [
    'tx_ewstemplatehub_hero_style' => [
        'label' => $ll . 'field.hero_style',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => $ll . 'field.hero_style.color', 'value' => 'color'],
                ['label' => $ll . 'field.hero_style.gradient', 'value' => 'gradient'],
                ['label' => $ll . 'field.hero_style.image', 'value' => 'image'],
            ],
            'default' => 'color',
        ],
    ],
    'tx_ewstemplatehub_hero_height' => [
        'label' => $ll . 'field.hero_height',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => $ll . 'field.hero_height.small', 'value' => 'small'],
                ['label' => $ll . 'field.hero_height.medium', 'value' => 'medium'],
                ['label' => $ll . 'field.hero_height.large', 'value' => 'large'],
            ],
            'default' => 'medium',
        ],
    ],
    'tx_ewstemplatehub_hero_alignment' => [
        'label' => $ll . 'field.hero_alignment',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => $ll . 'field.hero_alignment.left', 'value' => 'left'],
                ['label' => $ll . 'field.hero_alignment.center', 'value' => 'center'],
                ['label' => $ll . 'field.hero_alignment.right', 'value' => 'right'],
            ],
            'default' => 'center',
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $heroColumns);

$GLOBALS['TCA']['tt_content']['palettes']['ewsHeroSettings'] = [
    'label' => $ll . 'palette.hero_settings',
    'showitem' => 'tx_ewstemplatehub_hero_style, tx_ewstemplatehub_hero_height, tx_ewstemplatehub_hero_alignment',
];

$GLOBALS['TCA']['tt_content']['types']['ewstemplates_hero'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            header;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_formlabel,
            subheader;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:subheader_formlabel,
            bodytext;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:bodytext_formlabel,
            --palette--;;ewsHeroSettings,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:images,
            image,
        --div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.appearance,
            header_link;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_link_formlabel,
        --div--;' . $ll . 'tab.frame,
            --palette--;;ewsFrame,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
    ',
    'columnsOverrides' => [
        'bodytext' => [
            'config' => [
                'enableRichtext' => true,
            ],
        ],
        'image' => [
            'config' => [
                'maxitems' => 1,
            ],
        ],
    ],
];

// ---------------------------------------------------------------------------
// Card Group
// ---------------------------------------------------------------------------
ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => $ll . 'ctype.cardgroup',
        'value' => 'ewstemplates_cardgroup',
        'icon' => 'content-textpic',
        'group' => 'ews',
    ]
);

$cardGroupColumns = [
    'tx_ewstemplatehub_card_items' => [
        'label' => $ll . 'field.card_items',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_ewstemplatehub_card_item',
            'foreign_field' => 'tt_content_uid',
            'foreign_sortby' => 'sorting',
            'maxitems' => 99,
            'appearance' => [
                'collapseAll' => true,
                'expandSingle' => true,
                'useSortable' => true,
                'enabledControls' => [
                    'dragdrop' => true,
                    'new' => true,
                    'delete' => true,
                    'hide' => true,
                    'info' => true,
                ],
                'showNewRecordLink' => true,
                'newRecordLinkTitle' => $ll . 'field.card_items.add',
            ],
        ],
    ],
    'tx_ewstemplatehub_columns' => [
        'label' => $ll . 'field.columns',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => $ll . 'field.columns.2', 'value' => '2'],
                ['label' => $ll . 'field.columns.3', 'value' => '3'],
                ['label' => $ll . 'field.columns.4', 'value' => '4'],
            ],
            'default' => '3',
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $cardGroupColumns);

$GLOBALS['TCA']['tt_content']['types']['ewstemplates_cardgroup'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            header;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_formlabel,
            tx_ewstemplatehub_columns,
            tx_ewstemplatehub_card_items,
        --div--;' . $ll . 'tab.frame,
            --palette--;;ewsFrame,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
    ',
    'columnsOverrides' => [
        'header' => [
            'config' => [
                'required' => false,
            ],
        ],
    ],
];

// ---------------------------------------------------------------------------
// Carousel / Slider
// ---------------------------------------------------------------------------
ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => $ll . 'ctype.carousel',
        'value' => 'ewstemplates_carousel',
        'icon' => 'content-carousel-item-textandimage',
        'group' => 'ews',
    ]
);

$carouselColumns = [
    'tx_ewstemplatehub_carousel_items' => [
        'label' => $ll . 'field.carousel_items',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_ewstemplatehub_carousel_item',
            'foreign_field' => 'tt_content_uid',
            'foreign_sortby' => 'sorting',
            'maxitems' => 99,
            'appearance' => [
                'collapseAll' => true,
                'expandSingle' => true,
                'useSortable' => true,
                'enabledControls' => [
                    'dragdrop' => true,
                    'new' => true,
                    'delete' => true,
                    'hide' => true,
                    'info' => true,
                ],
                'showNewRecordLink' => true,
                'newRecordLinkTitle' => $ll . 'field.carousel_items.add',
            ],
        ],
    ],
    'tx_ewstemplatehub_carousel_autoplay' => [
        'label' => $ll . 'field.carousel_autoplay',
        'config' => [
            'type' => 'check',
            'default' => 1,
        ],
    ],
    'tx_ewstemplatehub_carousel_interval' => [
        'label' => $ll . 'field.carousel_interval',
        'config' => [
            'type' => 'input',
            'size' => 10,
            'eval' => 'int',
            'default' => 5000,
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $carouselColumns);

$GLOBALS['TCA']['tt_content']['palettes']['ewsCarouselSettings'] = [
    'label' => $ll . 'palette.carousel_settings',
    'showitem' => 'tx_ewstemplatehub_carousel_autoplay, tx_ewstemplatehub_carousel_interval',
];

$GLOBALS['TCA']['tt_content']['types']['ewstemplates_carousel'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            header;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_formlabel,
            --palette--;;ewsCarouselSettings,
            tx_ewstemplatehub_carousel_items,
        --div--;' . $ll . 'tab.frame,
            --palette--;;ewsFrame,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
    ',
    'columnsOverrides' => [
        'header' => [
            'config' => [
                'required' => false,
            ],
        ],
    ],
];

// ---------------------------------------------------------------------------
// Icon Group
// ---------------------------------------------------------------------------
ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => $ll . 'ctype.icongroup',
        'value' => 'ewstemplates_icongroup',
        'icon' => 'content-bullets',
        'group' => 'ews',
    ]
);

$iconGroupColumns = [
    'tx_ewstemplatehub_icon_items' => [
        'label' => $ll . 'field.icon_items',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_ewstemplatehub_icon_item',
            'foreign_field' => 'tt_content_uid',
            'foreign_sortby' => 'sorting',
            'maxitems' => 99,
            'appearance' => [
                'collapseAll' => true,
                'expandSingle' => true,
                'useSortable' => true,
                'enabledControls' => [
                    'dragdrop' => true,
                    'new' => true,
                    'delete' => true,
                    'hide' => true,
                    'info' => true,
                ],
                'showNewRecordLink' => true,
                'newRecordLinkTitle' => $ll . 'field.icon_items.add',
            ],
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $iconGroupColumns);

$GLOBALS['TCA']['tt_content']['types']['ewstemplates_icongroup'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            header;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_formlabel,
            tx_ewstemplatehub_columns,
            tx_ewstemplatehub_icon_items,
        --div--;' . $ll . 'tab.frame,
            --palette--;;ewsFrame,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
    ',
    'columnsOverrides' => [
        'header' => [
            'config' => [
                'required' => false,
            ],
        ],
    ],
];

// ---------------------------------------------------------------------------
// Call to Action
// ---------------------------------------------------------------------------
ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => $ll . 'ctype.cta',
        'value' => 'ewstemplates_cta',
        'icon' => 'content-special-uploads',
        'group' => 'ews',
    ]
);

$ctaColumns = [
    'tx_ewstemplatehub_cta_style' => [
        'label' => $ll . 'field.cta_style',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => $ll . 'field.cta_style.standard', 'value' => 'standard'],
                ['label' => $ll . 'field.cta_style.highlight', 'value' => 'highlight'],
                ['label' => $ll . 'field.cta_style.banner', 'value' => 'banner'],
            ],
            'default' => 'standard',
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $ctaColumns);

$GLOBALS['TCA']['tt_content']['types']['ewstemplates_cta'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            header;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_formlabel,
            subheader;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:subheader_formlabel,
            bodytext;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:bodytext_formlabel,
            tx_ewstemplatehub_cta_style,
        --div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.appearance,
            header_link;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_link_formlabel,
        --div--;' . $ll . 'tab.frame,
            --palette--;;ewsFrame,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
    ',
    'columnsOverrides' => [
        'bodytext' => [
            'config' => [
                'enableRichtext' => true,
            ],
        ],
    ],
];

// ---------------------------------------------------------------------------
// Testimonials
// ---------------------------------------------------------------------------
ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => $ll . 'ctype.testimonial',
        'value' => 'ewstemplates_testimonial',
        'icon' => 'content-quote',
        'group' => 'ews',
    ]
);

$testimonialColumns = [
    'tx_ewstemplatehub_testimonial_items' => [
        'label' => $ll . 'field.testimonial_items',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_ewstemplatehub_testimonial_item',
            'foreign_field' => 'tt_content_uid',
            'foreign_sortby' => 'sorting',
            'maxitems' => 99,
            'appearance' => [
                'collapseAll' => true,
                'expandSingle' => true,
                'useSortable' => true,
                'enabledControls' => [
                    'dragdrop' => true,
                    'new' => true,
                    'delete' => true,
                    'hide' => true,
                    'info' => true,
                ],
                'showNewRecordLink' => true,
                'newRecordLinkTitle' => $ll . 'field.testimonial_items.add',
            ],
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $testimonialColumns);

$GLOBALS['TCA']['tt_content']['types']['ewstemplates_testimonial'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            header;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_formlabel,
            tx_ewstemplatehub_testimonial_items,
        --div--;' . $ll . 'tab.frame,
            --palette--;;ewsFrame,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
    ',
    'columnsOverrides' => [
        'header' => [
            'config' => [
                'required' => false,
            ],
        ],
    ],
];

// ---------------------------------------------------------------------------
// Quote
// ---------------------------------------------------------------------------
ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => $ll . 'ctype.quote',
        'value' => 'ewstemplates_quote',
        'icon' => 'content-quote',
        'group' => 'ews',
    ]
);

$quoteColumns = [
    'tx_ewstemplatehub_quote_style' => [
        'label' => $ll . 'field.quote_style',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => $ll . 'field.quote_style.standard', 'value' => 'standard'],
                ['label' => $ll . 'field.quote_style.large', 'value' => 'large'],
                ['label' => $ll . 'field.quote_style.bordered', 'value' => 'bordered'],
            ],
            'default' => 'standard',
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $quoteColumns);

$GLOBALS['TCA']['tt_content']['types']['ewstemplates_quote'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            bodytext;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:bodytext_formlabel,
            header;' . $ll . 'field.quote_author,
            subheader;' . $ll . 'field.quote_source,
            tx_ewstemplatehub_quote_style,
        --div--;' . $ll . 'tab.frame,
            --palette--;;ewsFrame,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
    ',
    'columnsOverrides' => [
        'bodytext' => [
            'config' => [
                'enableRichtext' => true,
            ],
        ],
        'header' => [
            'config' => [
                'required' => false,
            ],
        ],
    ],
];

// ---------------------------------------------------------------------------
// Social Links
// ---------------------------------------------------------------------------
ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => $ll . 'ctype.sociallinks',
        'value' => 'ewstemplates_sociallinks',
        'icon' => 'content-menu-pages',
        'group' => 'ews',
    ]
);

$socialLinksColumns = [
    'tx_ewstemplatehub_social_items' => [
        'label' => $ll . 'field.social_items',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_ewstemplatehub_social_item',
            'foreign_field' => 'tt_content_uid',
            'foreign_sortby' => 'sorting',
            'maxitems' => 99,
            'appearance' => [
                'collapseAll' => true,
                'expandSingle' => true,
                'useSortable' => true,
                'enabledControls' => [
                    'dragdrop' => true,
                    'new' => true,
                    'delete' => true,
                    'hide' => true,
                    'info' => true,
                ],
                'showNewRecordLink' => true,
                'newRecordLinkTitle' => $ll . 'field.social_items.add',
            ],
        ],
    ],
    'tx_ewstemplatehub_social_style' => [
        'label' => $ll . 'field.social_style',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => $ll . 'field.social_style.icon_only', 'value' => 'icon-only'],
                ['label' => $ll . 'field.social_style.icon_text', 'value' => 'icon-text'],
                ['label' => $ll . 'field.social_style.text_only', 'value' => 'text-only'],
            ],
            'default' => 'icon-text',
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $socialLinksColumns);

$GLOBALS['TCA']['tt_content']['types']['ewstemplates_sociallinks'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            header;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_formlabel,
            tx_ewstemplatehub_social_style,
            tx_ewstemplatehub_social_items,
        --div--;' . $ll . 'tab.frame,
            --palette--;;ewsFrame,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
    ',
    'columnsOverrides' => [
        'header' => [
            'config' => [
                'required' => false,
            ],
        ],
    ],
];

// ---------------------------------------------------------------------------
// Timeline
// ---------------------------------------------------------------------------
ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => $ll . 'ctype.timeline',
        'value' => 'ewstemplates_timeline',
        'icon' => 'content-menu-pages',
        'group' => 'ews',
    ]
);

$timelineColumns = [
    'tx_ewstemplatehub_timeline_items' => [
        'label' => $ll . 'field.timeline_items',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_ewstemplatehub_timeline_item',
            'foreign_field' => 'tt_content_uid',
            'foreign_sortby' => 'sorting',
            'maxitems' => 99,
            'appearance' => [
                'collapseAll' => true,
                'expandSingle' => true,
                'useSortable' => true,
                'enabledControls' => [
                    'dragdrop' => true,
                    'new' => true,
                    'delete' => true,
                    'hide' => true,
                    'info' => true,
                ],
                'showNewRecordLink' => true,
                'newRecordLinkTitle' => $ll . 'field.timeline_items.add',
            ],
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $timelineColumns);

$GLOBALS['TCA']['tt_content']['types']['ewstemplates_timeline'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            header;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_formlabel,
            tx_ewstemplatehub_timeline_items,
        --div--;' . $ll . 'tab.frame,
            --palette--;;ewsFrame,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
    ',
    'columnsOverrides' => [
        'header' => [
            'config' => [
                'required' => false,
            ],
        ],
    ],
];

// ---------------------------------------------------------------------------
// Pricing Table
// ---------------------------------------------------------------------------
ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => $ll . 'ctype.pricing',
        'value' => 'ewstemplates_pricing',
        'icon' => 'content-table',
        'group' => 'ews',
    ]
);

$pricingColumns = [
    'tx_ewstemplatehub_pricing_items' => [
        'label' => $ll . 'field.pricing_items',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_ewstemplatehub_pricing_item',
            'foreign_field' => 'tt_content_uid',
            'foreign_sortby' => 'sorting',
            'maxitems' => 99,
            'appearance' => [
                'collapseAll' => true,
                'expandSingle' => true,
                'useSortable' => true,
                'enabledControls' => [
                    'dragdrop' => true,
                    'new' => true,
                    'delete' => true,
                    'hide' => true,
                    'info' => true,
                ],
                'showNewRecordLink' => true,
                'newRecordLinkTitle' => $ll . 'field.pricing_items.add',
            ],
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $pricingColumns);

$GLOBALS['TCA']['tt_content']['types']['ewstemplates_pricing'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            header;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_formlabel,
            tx_ewstemplatehub_columns,
            tx_ewstemplatehub_pricing_items,
        --div--;' . $ll . 'tab.frame,
            --palette--;;ewsFrame,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
    ',
    'columnsOverrides' => [
        'header' => [
            'config' => [
                'required' => false,
            ],
        ],
    ],
];

// ---------------------------------------------------------------------------
// Team Members
// ---------------------------------------------------------------------------
ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => $ll . 'ctype.team',
        'value' => 'ewstemplates_team',
        'icon' => 'content-textpic',
        'group' => 'ews',
    ]
);

$teamColumns = [
    'tx_ewstemplatehub_team_items' => [
        'label' => $ll . 'field.team_items',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_ewstemplatehub_team_item',
            'foreign_field' => 'tt_content_uid',
            'foreign_sortby' => 'sorting',
            'maxitems' => 99,
            'appearance' => [
                'collapseAll' => true,
                'expandSingle' => true,
                'useSortable' => true,
                'enabledControls' => [
                    'dragdrop' => true,
                    'new' => true,
                    'delete' => true,
                    'hide' => true,
                    'info' => true,
                ],
                'showNewRecordLink' => true,
                'newRecordLinkTitle' => $ll . 'field.team_items.add',
            ],
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $teamColumns);

$GLOBALS['TCA']['tt_content']['types']['ewstemplates_team'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            header;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_formlabel,
            tx_ewstemplatehub_columns,
            tx_ewstemplatehub_team_items,
        --div--;' . $ll . 'tab.frame,
            --palette--;;ewsFrame,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
    ',
    'columnsOverrides' => [
        'header' => [
            'config' => [
                'required' => false,
            ],
        ],
    ],
];

// ---------------------------------------------------------------------------
// Counter / Stats
// ---------------------------------------------------------------------------
ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => $ll . 'ctype.counter',
        'value' => 'ewstemplates_counter',
        'icon' => 'content-bullets',
        'group' => 'ews',
    ]
);

$counterColumns = [
    'tx_ewstemplatehub_counter_items' => [
        'label' => $ll . 'field.counter_items',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_ewstemplatehub_counter_item',
            'foreign_field' => 'tt_content_uid',
            'foreign_sortby' => 'sorting',
            'maxitems' => 99,
            'appearance' => [
                'collapseAll' => true,
                'expandSingle' => true,
                'useSortable' => true,
                'enabledControls' => [
                    'dragdrop' => true,
                    'new' => true,
                    'delete' => true,
                    'hide' => true,
                    'info' => true,
                ],
                'showNewRecordLink' => true,
                'newRecordLinkTitle' => $ll . 'field.counter_items.add',
            ],
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $counterColumns);

$GLOBALS['TCA']['tt_content']['types']['ewstemplates_counter'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            header;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_formlabel,
            tx_ewstemplatehub_counter_items,
        --div--;' . $ll . 'tab.frame,
            --palette--;;ewsFrame,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
    ',
    'columnsOverrides' => [
        'header' => [
            'config' => [
                'required' => false,
            ],
        ],
    ],
];

// ---------------------------------------------------------------------------
// Logo Cloud
// ---------------------------------------------------------------------------
ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => $ll . 'ctype.logocloud',
        'value' => 'ewstemplates_logocloud',
        'icon' => 'content-image',
        'group' => 'ews',
    ]
);

$logoCloudColumns = [
    'tx_ewstemplatehub_logo_items' => [
        'label' => $ll . 'field.logo_items',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_ewstemplatehub_logo_item',
            'foreign_field' => 'tt_content_uid',
            'foreign_sortby' => 'sorting',
            'maxitems' => 99,
            'appearance' => [
                'collapseAll' => true,
                'expandSingle' => true,
                'useSortable' => true,
                'enabledControls' => [
                    'dragdrop' => true,
                    'new' => true,
                    'delete' => true,
                    'hide' => true,
                    'info' => true,
                ],
                'showNewRecordLink' => true,
                'newRecordLinkTitle' => $ll . 'field.logo_items.add',
            ],
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $logoCloudColumns);

$GLOBALS['TCA']['tt_content']['types']['ewstemplates_logocloud'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            header;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_formlabel,
            tx_ewstemplatehub_columns,
            tx_ewstemplatehub_logo_items,
        --div--;' . $ll . 'tab.frame,
            --palette--;;ewsFrame,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
    ',
    'columnsOverrides' => [
        'header' => [
            'config' => [
                'required' => false,
            ],
        ],
    ],
];

// ---------------------------------------------------------------------------
// Text + Icon
// ---------------------------------------------------------------------------
ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => $ll . 'ctype.texticon',
        'value' => 'ewstemplates_texticon',
        'icon' => 'content-beside-text-img-right',
        'group' => 'ews',
    ]
);

$textIconColumns = [
    'tx_ewstemplatehub_texticon_layout' => [
        'label' => $ll . 'field.texticon_layout',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => $ll . 'field.texticon_layout.icon_left', 'value' => 'icon-left'],
                ['label' => $ll . 'field.texticon_layout.icon_right', 'value' => 'icon-right'],
                ['label' => $ll . 'field.texticon_layout.icon_top', 'value' => 'icon-top'],
                ['label' => $ll . 'field.texticon_layout.icon_center', 'value' => 'icon-center'],
            ],
            'default' => 'icon-left',
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $textIconColumns);

$GLOBALS['TCA']['tt_content']['types']['ewstemplates_texticon'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            header;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_formlabel,
            subheader;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:subheader_formlabel,
            bodytext;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:bodytext_formlabel,
            tx_ewstemplatehub_texticon_layout,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:images,
            image,
        --div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.appearance,
            header_link;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_link_formlabel,
        --div--;' . $ll . 'tab.frame,
            --palette--;;ewsFrame,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
    ',
    'columnsOverrides' => [
        'bodytext' => [
            'config' => [
                'enableRichtext' => true,
            ],
        ],
        'image' => [
            'config' => [
                'maxitems' => 1,
            ],
        ],
    ],
];

// ---------------------------------------------------------------------------
// Contact Box
// ---------------------------------------------------------------------------
ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => $ll . 'ctype.contact',
        'value' => 'ewstemplates_contact',
        'icon' => 'content-info',
        'group' => 'ews',
    ]
);

$contactColumns = [
    'tx_ewstemplatehub_contact_phone' => [
        'label' => $ll . 'field.contact_phone',
        'config' => [
            'type' => 'input',
            'size' => 30,
            'max' => 50,
        ],
    ],
    'tx_ewstemplatehub_contact_email' => [
        'label' => $ll . 'field.contact_email',
        'config' => [
            'type' => 'email',
            'size' => 40,
        ],
    ],
    'tx_ewstemplatehub_contact_style' => [
        'label' => $ll . 'field.contact_style',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => $ll . 'field.contact_style.card', 'value' => 'card'],
                ['label' => $ll . 'field.contact_style.inline', 'value' => 'inline'],
                ['label' => $ll . 'field.contact_style.sidebar', 'value' => 'sidebar'],
            ],
            'default' => 'card',
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $contactColumns);

$GLOBALS['TCA']['tt_content']['palettes']['ewsContactDetails'] = [
    'label' => $ll . 'palette.contact_details',
    'showitem' => 'tx_ewstemplatehub_contact_phone, tx_ewstemplatehub_contact_email',
];

$GLOBALS['TCA']['tt_content']['types']['ewstemplates_contact'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            header;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_formlabel,
            bodytext;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:bodytext_formlabel,
            --palette--;;ewsContactDetails,
            tx_ewstemplatehub_contact_style,
        --div--;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:tabs.appearance,
            header_link;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_link_formlabel,
        --div--;' . $ll . 'tab.frame,
            --palette--;;ewsFrame,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
    ',
    'columnsOverrides' => [
        'bodytext' => [
            'config' => [
                'enableRichtext' => true,
            ],
        ],
    ],
];

// ---------------------------------------------------------------------------
// Newsletter Signup
// ---------------------------------------------------------------------------
ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => $ll . 'ctype.newsletter',
        'value' => 'ewstemplates_newsletter',
        'icon' => 'content-form',
        'group' => 'ews',
    ]
);

$newsletterColumns = [
    'tx_ewstemplatehub_newsletter_action' => [
        'label' => $ll . 'field.newsletter_action',
        'config' => [
            'type' => 'input',
            'size' => 60,
            'max' => 500,
            'placeholder' => 'https://...',
        ],
    ],
    'tx_ewstemplatehub_newsletter_style' => [
        'label' => $ll . 'field.newsletter_style',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => $ll . 'field.newsletter_style.inline', 'value' => 'inline'],
                ['label' => $ll . 'field.newsletter_style.stacked', 'value' => 'stacked'],
                ['label' => $ll . 'field.newsletter_style.minimal', 'value' => 'minimal'],
            ],
            'default' => 'inline',
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $newsletterColumns);

$GLOBALS['TCA']['tt_content']['types']['ewstemplates_newsletter'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            header;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_formlabel,
            subheader;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:subheader_formlabel,
            bodytext;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:bodytext_formlabel,
            tx_ewstemplatehub_newsletter_action,
            tx_ewstemplatehub_newsletter_style,
        --div--;' . $ll . 'tab.frame,
            --palette--;;ewsFrame,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
    ',
    'columnsOverrides' => [
        'bodytext' => [
            'config' => [
                'enableRichtext' => true,
            ],
        ],
    ],
];

// ---------------------------------------------------------------------------
// Grid Layout
// ---------------------------------------------------------------------------
ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => $ll . 'ctype.grid',
        'value' => 'ewstemplates_grid',
        'icon' => 'content-beside-text-img-centered-right',
        'group' => 'ews',
    ]
);

$gridColumns = [
    'tx_ewstemplatehub_grid_items' => [
        'label' => $ll . 'field.grid_items',
        'config' => [
            'type' => 'inline',
            'foreign_table' => 'tx_ewstemplatehub_grid_column',
            'foreign_field' => 'tt_content_uid',
            'foreign_sortby' => 'sorting',
            'maxitems' => 12,
            'appearance' => [
                'collapseAll' => true,
                'expandSingle' => true,
                'useSortable' => true,
                'enabledControls' => [
                    'dragdrop' => true,
                    'new' => true,
                    'delete' => true,
                    'hide' => true,
                    'info' => true,
                ],
                'showNewRecordLink' => true,
                'newRecordLinkTitle' => $ll . 'field.grid_items.add',
            ],
        ],
    ],
    'tx_ewstemplatehub_grid_columns' => [
        'label' => $ll . 'field.grid_columns',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => $ll . 'field.grid_columns.1', 'value' => '1'],
                ['label' => $ll . 'field.grid_columns.2', 'value' => '2'],
                ['label' => $ll . 'field.grid_columns.3', 'value' => '3'],
                ['label' => $ll . 'field.grid_columns.4', 'value' => '4'],
            ],
            'default' => '2',
        ],
    ],
    'tx_ewstemplatehub_grid_gap' => [
        'label' => $ll . 'field.grid_gap',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'items' => [
                ['label' => $ll . 'field.grid_gap.none', 'value' => 'none'],
                ['label' => $ll . 'field.grid_gap.small', 'value' => 'small'],
                ['label' => $ll . 'field.grid_gap.normal', 'value' => 'normal'],
                ['label' => $ll . 'field.grid_gap.large', 'value' => 'large'],
            ],
            'default' => 'normal',
        ],
    ],
];

ExtensionManagementUtility::addTCAcolumns('tt_content', $gridColumns);

$GLOBALS['TCA']['tt_content']['palettes']['ewsGridSettings'] = [
    'label' => $ll . 'palette.grid_settings',
    'showitem' => 'tx_ewstemplatehub_grid_columns, tx_ewstemplatehub_grid_gap',
];

$GLOBALS['TCA']['tt_content']['types']['ewstemplates_grid'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            header;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_formlabel,
            --palette--;;ewsGridSettings,
            tx_ewstemplatehub_grid_items,
        --div--;' . $ll . 'tab.frame,
            --palette--;;ewsFrame,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
    ',
    'columnsOverrides' => [
        'header' => [
            'config' => [
                'required' => false,
            ],
        ],
    ],
];

// ---------------------------------------------------------------------------
// Demo Content / Style Guide
// ---------------------------------------------------------------------------
ExtensionManagementUtility::addTcaSelectItem(
    'tt_content',
    'CType',
    [
        'label' => $ll . 'ctype.democontent',
        'value' => 'ewstemplates_democontent',
        'icon' => 'content-text',
        'group' => 'ews',
    ]
);

$GLOBALS['TCA']['tt_content']['types']['ewstemplates_democontent'] = [
    'showitem' => '
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:general,
            --palette--;;general,
            header;LLL:EXT:frontend/Resources/Private/Language/locallang_ttc.xlf:header_formlabel,
        --div--;' . $ll . 'tab.frame,
            --palette--;;ewsFrame,
        --div--;LLL:EXT:core/Resources/Private/Language/Form/locallang_tabs.xlf:access,
            --palette--;;hidden,
            --palette--;;access,
    ',
    'columnsOverrides' => [
        'header' => [
            'config' => [
                'required' => false,
            ],
        ],
    ],
];

