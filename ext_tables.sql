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
-- Table structure for tx_ewstemplatehub_carousel_item
--
CREATE TABLE tx_ewstemplatehub_carousel_item (
    tt_content_uid int(11) DEFAULT '0' NOT NULL,
    header varchar(255) DEFAULT '' NOT NULL,
    bodytext text,
    image int(11) DEFAULT '0' NOT NULL,
    header_link varchar(1024) DEFAULT '' NOT NULL,
    sorting int(11) DEFAULT '0' NOT NULL
);

--
-- Table structure for tx_ewstemplatehub_icon_item
--
CREATE TABLE tx_ewstemplatehub_icon_item (
    tt_content_uid int(11) DEFAULT '0' NOT NULL,
    header varchar(255) DEFAULT '' NOT NULL,
    bodytext text,
    tx_ewstemplatehub_icon_name varchar(100) DEFAULT '' NOT NULL,
    header_link varchar(1024) DEFAULT '' NOT NULL,
    sorting int(11) DEFAULT '0' NOT NULL
);

--
-- Table structure for tx_ewstemplatehub_testimonial_item
--
CREATE TABLE tx_ewstemplatehub_testimonial_item (
    tt_content_uid int(11) DEFAULT '0' NOT NULL,
    header varchar(255) DEFAULT '' NOT NULL,
    subheader varchar(255) DEFAULT '' NOT NULL,
    bodytext text,
    image int(11) DEFAULT '0' NOT NULL,
    sorting int(11) DEFAULT '0' NOT NULL
);

--
-- Table structure for tx_ewstemplatehub_social_item
--
CREATE TABLE tx_ewstemplatehub_social_item (
    tt_content_uid int(11) DEFAULT '0' NOT NULL,
    header varchar(255) DEFAULT '' NOT NULL,
    header_link varchar(1024) DEFAULT '' NOT NULL,
    tx_ewstemplatehub_social_platform varchar(20) DEFAULT 'website' NOT NULL,
    sorting int(11) DEFAULT '0' NOT NULL
);

--
-- Table structure for tx_ewstemplatehub_grid_column
--
CREATE TABLE tx_ewstemplatehub_grid_column (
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
    tx_ewstemplatehub_grid_items int(11) DEFAULT '0' NOT NULL,
    tx_ewstemplatehub_grid_columns varchar(10) DEFAULT '2' NOT NULL,
    tx_ewstemplatehub_grid_gap varchar(20) DEFAULT 'normal' NOT NULL,
    tx_ewstemplatehub_hero_style varchar(20) DEFAULT 'color' NOT NULL,
    tx_ewstemplatehub_hero_height varchar(20) DEFAULT 'medium' NOT NULL,
    tx_ewstemplatehub_hero_alignment varchar(20) DEFAULT 'center' NOT NULL,
    tx_ewstemplatehub_frame_bg varchar(20) DEFAULT 'none' NOT NULL,
    tx_ewstemplatehub_frame_width varchar(20) DEFAULT 'container' NOT NULL,
    tx_ewstemplatehub_frame_spacing varchar(20) DEFAULT 'medium' NOT NULL,
    tx_ewstemplatehub_carousel_items int(11) DEFAULT '0' NOT NULL,
    tx_ewstemplatehub_carousel_autoplay tinyint(4) DEFAULT '1' NOT NULL,
    tx_ewstemplatehub_carousel_interval int(11) DEFAULT '5000' NOT NULL,
    tx_ewstemplatehub_icon_items int(11) DEFAULT '0' NOT NULL,
    tx_ewstemplatehub_cta_style varchar(20) DEFAULT 'standard' NOT NULL,
    tx_ewstemplatehub_testimonial_items int(11) DEFAULT '0' NOT NULL,
    tx_ewstemplatehub_quote_style varchar(20) DEFAULT 'standard' NOT NULL,
    tx_ewstemplatehub_social_items int(11) DEFAULT '0' NOT NULL,
    tx_ewstemplatehub_social_style varchar(20) DEFAULT 'icon-text' NOT NULL,
    tx_ewstemplatehub_timeline_items int(11) DEFAULT '0' NOT NULL,
    tx_ewstemplatehub_pricing_items int(11) DEFAULT '0' NOT NULL,
    tx_ewstemplatehub_team_items int(11) DEFAULT '0' NOT NULL,
    tx_ewstemplatehub_counter_items int(11) DEFAULT '0' NOT NULL,
    tx_ewstemplatehub_logo_items int(11) DEFAULT '0' NOT NULL,
    tx_ewstemplatehub_texticon_layout varchar(20) DEFAULT 'icon-left' NOT NULL,
    tx_ewstemplatehub_contact_phone varchar(50) DEFAULT '' NOT NULL,
    tx_ewstemplatehub_contact_email varchar(255) DEFAULT '' NOT NULL,
    tx_ewstemplatehub_contact_style varchar(20) DEFAULT 'card' NOT NULL,
    tx_ewstemplatehub_newsletter_action varchar(500) DEFAULT '' NOT NULL,
    tx_ewstemplatehub_newsletter_style varchar(20) DEFAULT 'inline' NOT NULL
);

--
-- Table structure for tx_ewstemplatehub_timeline_item
--
CREATE TABLE tx_ewstemplatehub_timeline_item (
    tt_content_uid int(11) DEFAULT '0' NOT NULL,
    header varchar(255) DEFAULT '' NOT NULL,
    bodytext text,
    tx_ewstemplatehub_date varchar(100) DEFAULT '' NOT NULL,
    image int(11) DEFAULT '0' NOT NULL,
    sorting int(11) DEFAULT '0' NOT NULL
);

--
-- Table structure for tx_ewstemplatehub_pricing_item
--
CREATE TABLE tx_ewstemplatehub_pricing_item (
    tt_content_uid int(11) DEFAULT '0' NOT NULL,
    header varchar(255) DEFAULT '' NOT NULL,
    subheader varchar(255) DEFAULT '' NOT NULL,
    bodytext text,
    header_link varchar(1024) DEFAULT '' NOT NULL,
    tx_ewstemplatehub_pricing_featured tinyint(4) DEFAULT '0' NOT NULL,
    sorting int(11) DEFAULT '0' NOT NULL
);

--
-- Table structure for tx_ewstemplatehub_team_item
--
CREATE TABLE tx_ewstemplatehub_team_item (
    tt_content_uid int(11) DEFAULT '0' NOT NULL,
    header varchar(255) DEFAULT '' NOT NULL,
    subheader varchar(255) DEFAULT '' NOT NULL,
    bodytext text,
    image int(11) DEFAULT '0' NOT NULL,
    header_link varchar(1024) DEFAULT '' NOT NULL,
    sorting int(11) DEFAULT '0' NOT NULL
);

--
-- Table structure for tx_ewstemplatehub_counter_item
--
CREATE TABLE tx_ewstemplatehub_counter_item (
    tt_content_uid int(11) DEFAULT '0' NOT NULL,
    header varchar(255) DEFAULT '' NOT NULL,
    tx_ewstemplatehub_counter_value varchar(20) DEFAULT '' NOT NULL,
    tx_ewstemplatehub_counter_prefix varchar(10) DEFAULT '' NOT NULL,
    tx_ewstemplatehub_counter_suffix varchar(10) DEFAULT '' NOT NULL,
    sorting int(11) DEFAULT '0' NOT NULL
);

--
-- Table structure for tx_ewstemplatehub_logo_item
--
CREATE TABLE tx_ewstemplatehub_logo_item (
    tt_content_uid int(11) DEFAULT '0' NOT NULL,
    header varchar(255) DEFAULT '' NOT NULL,
    image int(11) DEFAULT '0' NOT NULL,
    header_link varchar(1024) DEFAULT '' NOT NULL,
    sorting int(11) DEFAULT '0' NOT NULL
);
