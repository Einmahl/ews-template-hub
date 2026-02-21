<?php

defined('TYPO3') or die();

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTypoScriptSetup(
    '@import "EXT:ews_template_hub/Configuration/TypoScript/setup.typoscript"'
);

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTypoScriptConstants(
    '@import "EXT:ews_template_hub/Configuration/TypoScript/constants.typoscript"'
);
