<?php

defined('TYPO3') or die();

// Load base extension TypoScript
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTypoScriptSetup(
    '@import "EXT:ews_template_hub/Configuration/TypoScript/setup.typoscript"'
);

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTypoScriptConstants(
    '@import "EXT:ews_template_hub/Configuration/TypoScript/constants.typoscript"'
);

// Dynamically load active template's TypoScript and PageTSconfig
(static function (): void {
    $settingsFile = \TYPO3\CMS\Core\Core\Environment::getVarPath() . '/ews_template_hub_active.json';

    if (!file_exists($settingsFile)) {
        return;
    }

    $data = json_decode((string)file_get_contents($settingsFile), true);
    $activeTemplate = $data['activeTemplate'] ?? null;

    if ($activeTemplate === null) {
        return;
    }

    // Path-traversal protection: only allow alphanumeric, hyphens, underscores
    if (!preg_match('/^[a-zA-Z0-9_-]+$/', $activeTemplate)) {
        return;
    }

    $libraryBase = 'EXT:ews_template_hub/Resources/Private/Library/' . $activeTemplate . '/';

    // Load template-specific setup.typoscript
    $setupFile = \TYPO3\CMS\Core\Utility\GeneralUtility::getFileAbsFileName(
        $libraryBase . 'Configuration/setup.typoscript'
    );
    if ($setupFile && file_exists($setupFile)) {
        \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTypoScriptSetup(
            '@import "' . $libraryBase . 'Configuration/setup.typoscript"'
        );
    }

    // Load template-specific constants.typoscript
    $constantsFile = \TYPO3\CMS\Core\Utility\GeneralUtility::getFileAbsFileName(
        $libraryBase . 'Configuration/constants.typoscript'
    );
    if ($constantsFile && file_exists($constantsFile)) {
        \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTypoScriptConstants(
            '@import "' . $libraryBase . 'Configuration/constants.typoscript"'
        );
    }

    // Load template-specific BackendLayouts PageTSconfig
    $pageTsFile = \TYPO3\CMS\Core\Utility\GeneralUtility::getFileAbsFileName(
        $libraryBase . 'Configuration/PageTS/BackendLayouts.tsconfig'
    );
    if ($pageTsFile && file_exists($pageTsFile)) {
        \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addPageTSConfig(
            '@import "' . $libraryBase . 'Configuration/PageTS/BackendLayouts.tsconfig"'
        );
    }

    // Include override CSS if the admin has saved custom settings
    $overrideCssFile = \TYPO3\CMS\Core\Utility\GeneralUtility::getFileAbsFileName(
        'EXT:ews_template_hub/Resources/Public/Library/' . $activeTemplate . '/Css/override.css'
    );
    if ($overrideCssFile && file_exists($overrideCssFile)) {
        \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTypoScriptSetup(
            'page.includeCSS.ewsTemplateOverride = EXT:ews_template_hub/Resources/Public/Library/' . $activeTemplate . '/Css/override.css'
        );
    }

    // Include override TypoScript constants (nav style, footer layout)
    $varPath = \TYPO3\CMS\Core\Core\Environment::getVarPath();
    $overrideTsFile = $varPath . '/ews_template_hub/' . $activeTemplate . '_override.typoscript';
    if (file_exists($overrideTsFile)) {
        \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTypoScriptConstants(
            (string)file_get_contents($overrideTsFile)
        );
    }
})();
