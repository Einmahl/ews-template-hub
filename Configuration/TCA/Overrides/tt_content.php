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
        'icon' => 'content-accordion',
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
        'icon' => 'content-tab',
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
        'icon' => 'content-banner',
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
        'icon' => 'content-card-group',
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

