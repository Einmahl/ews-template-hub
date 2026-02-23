<?php

declare(strict_types=1);

namespace Ews\EwsTemplateHub\Tests\Unit\Validation;

use PHPUnit\Framework\TestCase;

/**
 * Validates extension configuration files (ext_emconf, composer.json,
 * Services.yaml, ext_localconf, ext_tables.sql, language files).
 */
final class ExtensionConfigTest extends TestCase
{
    // ── ext_emconf.php ─────────────────────────────────────────────────────

    public function testExtEmconfExists(): void
    {
        self::assertFileExists(EXT_ROOT . 'ext_emconf.php');
    }

    public function testExtEmconfHasRequiredFields(): void
    {
        $_EXTKEY = 'ews_template_hub';
        $EM_CONF = [];
        include EXT_ROOT . 'ext_emconf.php';

        self::assertArrayHasKey('ews_template_hub', $EM_CONF);
        $conf = $EM_CONF['ews_template_hub'];

        self::assertArrayHasKey('title', $conf, 'Missing title');
        self::assertArrayHasKey('description', $conf, 'Missing description');
        self::assertArrayHasKey('version', $conf, 'Missing version');
        self::assertArrayHasKey('state', $conf, 'Missing state');
        self::assertArrayHasKey('constraints', $conf, 'Missing constraints');
    }

    public function testExtEmconfVersionIsValid(): void
    {
        $_EXTKEY = 'ews_template_hub';
        $EM_CONF = [];
        include EXT_ROOT . 'ext_emconf.php';

        $version = $EM_CONF['ews_template_hub']['version'];
        self::assertMatchesRegularExpression(
            '/^\d+\.\d+\.\d+$/',
            $version,
            "Version '$version' is not valid semver"
        );
    }

    public function testExtEmconfRequiresTypo3V13(): void
    {
        $_EXTKEY = 'ews_template_hub';
        $EM_CONF = [];
        include EXT_ROOT . 'ext_emconf.php';

        $depends = $EM_CONF['ews_template_hub']['constraints']['depends'] ?? [];
        self::assertArrayHasKey('typo3', $depends, 'Must depend on typo3');
        self::assertStringContainsString('13', $depends['typo3'], 'Must require TYPO3 v13');
    }

    public function testExtEmconfStateIsValid(): void
    {
        $_EXTKEY = 'ews_template_hub';
        $EM_CONF = [];
        include EXT_ROOT . 'ext_emconf.php';

        $validStates = ['alpha', 'beta', 'stable', 'experimental', 'test'];
        self::assertContains(
            $EM_CONF['ews_template_hub']['state'],
            $validStates,
            'ext_emconf state must be one of: ' . implode(', ', $validStates)
        );
    }

    // ── composer.json ──────────────────────────────────────────────────────

    public function testComposerJsonExists(): void
    {
        self::assertFileExists(EXT_ROOT . 'composer.json');
    }

    public function testComposerJsonIsValidJson(): void
    {
        $json = json_decode(file_get_contents(EXT_ROOT . 'composer.json'), true);
        self::assertIsArray($json, 'composer.json must be valid JSON');
    }

    public function testComposerJsonHasRequiredFields(): void
    {
        $json = json_decode(file_get_contents(EXT_ROOT . 'composer.json'), true);

        self::assertArrayHasKey('name', $json, 'Missing name');
        self::assertArrayHasKey('type', $json, 'Missing type');
        self::assertArrayHasKey('require', $json, 'Missing require');
        self::assertArrayHasKey('autoload', $json, 'Missing autoload');
    }

    public function testComposerJsonTypeIsTypo3Extension(): void
    {
        $json = json_decode(file_get_contents(EXT_ROOT . 'composer.json'), true);
        self::assertSame('typo3-cms-extension', $json['type']);
    }

    public function testComposerJsonHasPsr4Autoload(): void
    {
        $json = json_decode(file_get_contents(EXT_ROOT . 'composer.json'), true);
        $psr4 = $json['autoload']['psr-4'] ?? [];
        self::assertArrayHasKey('Ews\\EwsTemplateHub\\', $psr4, 'Missing PSR-4 autoload for Ews\\EwsTemplateHub\\');
        self::assertSame('Classes/', $psr4['Ews\\EwsTemplateHub\\']);
    }

    public function testComposerJsonRequiresPhp82(): void
    {
        $json = json_decode(file_get_contents(EXT_ROOT . 'composer.json'), true);
        self::assertArrayHasKey('php', $json['require'], 'Must require PHP');
        self::assertStringContainsString('8.2', $json['require']['php']);
    }

    public function testComposerJsonRequiresTypo3Packages(): void
    {
        $json = json_decode(file_get_contents(EXT_ROOT . 'composer.json'), true);
        $required = ['typo3/cms-core', 'typo3/cms-backend', 'typo3/cms-extbase', 'typo3/cms-fluid'];
        foreach ($required as $pkg) {
            self::assertArrayHasKey($pkg, $json['require'], "Missing require: $pkg");
        }
    }

    public function testComposerJsonHasExtensionKey(): void
    {
        $json = json_decode(file_get_contents(EXT_ROOT . 'composer.json'), true);
        $extKey = $json['extra']['typo3/cms']['extension-key'] ?? null;
        self::assertSame('ews_template_hub', $extKey);
    }

    // ── Services.yaml ──────────────────────────────────────────────────────

    public function testServicesYamlExists(): void
    {
        self::assertFileExists(EXT_ROOT . 'Configuration/Services.yaml');
    }

    public function testServicesYamlHasAutowiring(): void
    {
        $content = file_get_contents(EXT_ROOT . 'Configuration/Services.yaml');
        self::assertStringContainsString('autowire: true', $content, 'Services.yaml must enable autowire');
        self::assertStringContainsString('autoconfigure: true', $content, 'Services.yaml must enable autoconfigure');
    }

    public function testServicesYamlRegistersNamespace(): void
    {
        $content = file_get_contents(EXT_ROOT . 'Configuration/Services.yaml');
        self::assertStringContainsString('Ews\\EwsTemplateHub\\', $content);
        self::assertStringContainsString("'../Classes/*'", $content);
    }

    // ── ext_localconf.php ──────────────────────────────────────────────────

    public function testExtLocalconfExists(): void
    {
        self::assertFileExists(EXT_ROOT . 'ext_localconf.php');
    }

    public function testExtLocalconfHasPathTraversalProtection(): void
    {
        $content = file_get_contents(EXT_ROOT . 'ext_localconf.php');
        self::assertStringContainsString(
            "preg_match('/^[a-zA-Z0-9_-]+$/'",
            $content,
            'ext_localconf must validate template key against path traversal'
        );
    }

    public function testExtLocalconfChecksFileExistence(): void
    {
        $content = file_get_contents(EXT_ROOT . 'ext_localconf.php');
        // Must check file_exists before including TypoScript
        self::assertStringContainsString('file_exists', $content, 'ext_localconf must check file existence before loading TypoScript');
    }

    public function testExtLocalconfLoadsBaseTypoScript(): void
    {
        $content = file_get_contents(EXT_ROOT . 'ext_localconf.php');
        self::assertStringContainsString(
            'Configuration/TypoScript/setup.typoscript',
            $content,
            'ext_localconf must load base setup.typoscript'
        );
        self::assertStringContainsString(
            'Configuration/TypoScript/constants.typoscript',
            $content,
            'ext_localconf must load base constants.typoscript'
        );
    }

    // ── ext_tables.sql ─────────────────────────────────────────────────────

    public function testExtTablesSqlExists(): void
    {
        self::assertFileExists(EXT_ROOT . 'ext_tables.sql');
    }

    public function testExtTablesSqlDeclaresAllIrreTables(): void
    {
        $sqlContent = file_get_contents(EXT_ROOT . 'ext_tables.sql');

        $expectedTables = [
            'tx_ewstemplatehub_accordion_item',
            'tx_ewstemplatehub_tab_item',
            'tx_ewstemplatehub_card_item',
            'tx_ewstemplatehub_carousel_item',
            'tx_ewstemplatehub_icon_item',
            'tx_ewstemplatehub_testimonial_item',
            'tx_ewstemplatehub_social_item',
            'tx_ewstemplatehub_timeline_item',
            'tx_ewstemplatehub_pricing_item',
            'tx_ewstemplatehub_team_item',
            'tx_ewstemplatehub_counter_item',
            'tx_ewstemplatehub_logo_item',
        ];

        foreach ($expectedTables as $table) {
            self::assertStringContainsString(
                "CREATE TABLE $table",
                $sqlContent,
                "Missing CREATE TABLE for $table"
            );
        }
    }

    public function testExtTablesSqlDeclaresAllTtContentColumns(): void
    {
        $sqlContent = file_get_contents(EXT_ROOT . 'ext_tables.sql');

        // Must extend tt_content
        self::assertStringContainsString('CREATE TABLE tt_content', $sqlContent);

        // Key columns
        $requiredColumns = [
            'tx_ewstemplatehub_frame_bg',
            'tx_ewstemplatehub_frame_width',
            'tx_ewstemplatehub_frame_spacing',
        ];

        foreach ($requiredColumns as $col) {
            self::assertStringContainsString(
                $col,
                $sqlContent,
                "Missing tt_content column: $col"
            );
        }
    }

    public function testExtTablesSqlIrreTablesHaveParentField(): void
    {
        $sqlContent = file_get_contents(EXT_ROOT . 'ext_tables.sql');

        // Each IRRE table must have tt_content_uid field
        preg_match_all('/CREATE TABLE (tx_ewstemplatehub_\w+)\s*\(([^;]+)\)/s', $sqlContent, $matches);

        foreach ($matches[1] as $i => $tableName) {
            $tableBody = $matches[2][$i];
            self::assertStringContainsString(
                'tt_content_uid',
                $tableBody,
                "IRRE table '$tableName' missing tt_content_uid field"
            );
        }
    }

    public function testExtTablesSqlIrreTablesHaveSortingField(): void
    {
        $sqlContent = file_get_contents(EXT_ROOT . 'ext_tables.sql');

        preg_match_all('/CREATE TABLE (tx_ewstemplatehub_\w+)\s*\(([^;]+)\)/s', $sqlContent, $matches);

        foreach ($matches[1] as $i => $tableName) {
            $tableBody = $matches[2][$i];
            self::assertStringContainsString(
                'sorting',
                $tableBody,
                "IRRE table '$tableName' missing sorting field"
            );
        }
    }

    // ── Language files ─────────────────────────────────────────────────────

    public function testLocallangCeExists(): void
    {
        self::assertFileExists(
            EXT_ROOT . 'Resources/Private/Language/locallang_ce.xlf',
            'Content element language file missing'
        );
    }

    public function testLocallangModExists(): void
    {
        self::assertFileExists(
            EXT_ROOT . 'Resources/Private/Language/locallang_mod.xlf',
            'Backend module language file missing'
        );
    }

    public function testLocallangCeIsValidXml(): void
    {
        $path = EXT_ROOT . 'Resources/Private/Language/locallang_ce.xlf';
        $xml = simplexml_load_file($path);
        self::assertNotFalse($xml, 'locallang_ce.xlf is not valid XML');
    }

    // ── Backend module ─────────────────────────────────────────────────────

    public function testBackendModuleConfigExists(): void
    {
        self::assertFileExists(EXT_ROOT . 'Configuration/Backend/Modules.php');
    }

    public function testBackendModuleConfigReturnsArray(): void
    {
        $modules = require EXT_ROOT . 'Configuration/Backend/Modules.php';
        self::assertIsArray($modules, 'Modules.php must return an array');
        self::assertNotEmpty($modules, 'Modules.php must not be empty');
    }

    public function testIconsConfigExists(): void
    {
        self::assertFileExists(EXT_ROOT . 'Configuration/Icons.php');
    }

    public function testExtensionIconExists(): void
    {
        self::assertFileExists(EXT_ROOT . 'Resources/Public/Icons/Extension.svg');
    }

    // ── PHP classes ────────────────────────────────────────────────────────

    public function testTemplateServiceClassExists(): void
    {
        self::assertFileExists(EXT_ROOT . 'Classes/Service/TemplateService.php');
    }

    public function testTemplateControllerClassExists(): void
    {
        self::assertFileExists(EXT_ROOT . 'Classes/Controller/TemplateController.php');
    }

    public function testTemplateServiceIsFinal(): void
    {
        $content = file_get_contents(EXT_ROOT . 'Classes/Service/TemplateService.php');
        self::assertStringContainsString('final class TemplateService', $content);
    }

    public function testTemplateControllerIsFinal(): void
    {
        $content = file_get_contents(EXT_ROOT . 'Classes/Controller/TemplateController.php');
        self::assertStringContainsString('final class TemplateController', $content);
    }

    public function testTemplateControllerExtendsActionController(): void
    {
        $content = file_get_contents(EXT_ROOT . 'Classes/Controller/TemplateController.php');
        self::assertStringContainsString('extends ActionController', $content);
    }

    public function testTemplateServiceHasStrictTypes(): void
    {
        $content = file_get_contents(EXT_ROOT . 'Classes/Service/TemplateService.php');
        self::assertStringContainsString('declare(strict_types=1)', $content);
    }

    public function testTemplateControllerHasStrictTypes(): void
    {
        $content = file_get_contents(EXT_ROOT . 'Classes/Controller/TemplateController.php');
        self::assertStringContainsString('declare(strict_types=1)', $content);
    }
}
