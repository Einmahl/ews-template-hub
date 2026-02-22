--
-- Table structure for tx_ewstemplatehub_accordion_item
--
CREATE TABLE tx_ewstemplatehub_accordion_item (
    tt_content_uid int(11) DEFAULT '0' NOT NULL,
    header varchar(255) DEFAULT '' NOT NULL,
    bodytext text,
    sorting int(11) DEFAULT '0' NOT NULL
);

--
-- Table structure for tx_ewstemplatehub_tab_item
--
CREATE TABLE tx_ewstemplatehub_tab_item (
    tt_content_uid int(11) DEFAULT '0' NOT NULL,
    header varchar(255) DEFAULT '' NOT NULL,
    bodytext text,
    sorting int(11) DEFAULT '0' NOT NULL
);

--
-- Table structure for tx_ewstemplatehub_card_item
--
CREATE TABLE tx_ewstemplatehub_card_item (
    tt_content_uid int(11) DEFAULT '0' NOT NULL,
    header varchar(255) DEFAULT '' NOT NULL,
    bodytext text,
    image int(11) DEFAULT '0' NOT NULL,
    header_link varchar(1024) DEFAULT '' NOT NULL,
    sorting int(11) DEFAULT '0' NOT NULL
);

--
-- Additional fields for tt_content
--
CREATE TABLE tt_content (
    tx_ewstemplatehub_accordion_items int(11) DEFAULT '0' NOT NULL,
    tx_ewstemplatehub_tab_items int(11) DEFAULT '0' NOT NULL,
    tx_ewstemplatehub_card_items int(11) DEFAULT '0' NOT NULL,
    tx_ewstemplatehub_columns varchar(10) DEFAULT '3' NOT NULL,
    tx_ewstemplatehub_hero_style varchar(20) DEFAULT 'color' NOT NULL,
    tx_ewstemplatehub_hero_height varchar(20) DEFAULT 'medium' NOT NULL,
    tx_ewstemplatehub_hero_alignment varchar(20) DEFAULT 'center' NOT NULL,
    tx_ewstemplatehub_frame_bg varchar(20) DEFAULT 'none' NOT NULL,
    tx_ewstemplatehub_frame_width varchar(20) DEFAULT 'container' NOT NULL,
    tx_ewstemplatehub_frame_spacing varchar(20) DEFAULT 'medium' NOT NULL
);
