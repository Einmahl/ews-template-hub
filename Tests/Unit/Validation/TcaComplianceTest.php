<?php

declare(strict_types=1);

namespace Ews\EwsTemplateHub\Tests\Unit\Validation;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Validates TCA configuration against TYPO3 v13 standards.
 */
final class TcaComplianceTest extends TestCase
{
    private string $tcaDir;

    protected function setUp(): void
    {
        $this->tcaDir = EXT_ROOT . 'Configuration/TCA/';
    }

    // ── IRRE table TCA files ───────────────────────────────────────────────

    #[DataProvider('irreTableProvider')]
    public function testIrreTableHasCtrlSection(string $tcaFile): void
    {
        $tca = require $tcaFile;
        self::assertIsArray($tca, basename($tcaFile) . ' must return an array');
        self::assertArrayHasKey('ctrl', $tca, basename($tcaFile) . ' missing ctrl section');
    }

    #[DataProvider('irreTableProvider')]
    public function testIrreTableHasHideTableTrue(string $tcaFile): void
    {
        $tca = require $tcaFile;
        self::assertTrue(
            $tca['ctrl']['hideTable'] ?? false,
            basename($tcaFile) . ': IRRE tables must have hideTable => true'
        );
    }

    #[DataProvider('irreTableProvider')]
    public function testIrreTableHasSecurityIgnorePageTypeRestriction(string $tcaFile): void
    {
        $tca = require $tcaFile;
        self::assertTrue(
            $tca['ctrl']['security']['ignorePageTypeRestriction'] ?? false,
            basename($tcaFile) . ': IRRE tables must have security.ignorePageTypeRestriction => true'
        );
    }

    #[DataProvider('irreTableProvider')]
    public function testIrreTableHasRequiredCtrlFields(string $tcaFile): void
    {
        $tca = require $tcaFile;
        $ctrl = $tca['ctrl'];

        self::assertArrayHasKey('title', $ctrl, 'Missing ctrl.title');
        self::assertArrayHasKey('label', $ctrl, 'Missing ctrl.label');
        self::assertArrayHasKey('tstamp', $ctrl, 'Missing ctrl.tstamp');
        self::assertArrayHasKey('crdate', $ctrl, 'Missing ctrl.crdate');
        self::assertArrayHasKey('delete', $ctrl, 'Missing ctrl.delete');
        self::assertArrayHasKey('sortby', $ctrl, 'Missing ctrl.sortby');
    }

    #[DataProvider('irreTableProvider')]
    public function testIrreTableHasPassthroughParentField(string $tcaFile): void
    {
        $tca = require $tcaFile;
        self::assertArrayHasKey('columns', $tca, 'Missing columns section');
        self::assertArrayHasKey('tt_content_uid', $tca['columns'], 'Missing tt_content_uid column');
        self::assertSame(
            'passthrough',
            $tca['columns']['tt_content_uid']['config']['type'],
            'tt_content_uid must be type passthrough'
        );
    }

    #[DataProvider('irreTableProvider')]
    public function testIrreTableHasTypesSection(string $tcaFile): void
    {
        $tca = require $tcaFile;
        self::assertArrayHasKey('types', $tca, basename($tcaFile) . ' missing types section');
        self::assertArrayHasKey('0', $tca['types'], "types must have a '0' entry");
        self::assertArrayHasKey('showitem', $tca['types']['0'], "types.0 must have showitem");
    }

    #[DataProvider('irreTableProvider')]
    public function testIrreTableUsesLocallangForTitle(string $tcaFile): void
    {
        $tca = require $tcaFile;
        self::assertStringStartsWith(
            'LLL:EXT:ews_template_hub/',
            $tca['ctrl']['title'],
            basename($tcaFile) . ': ctrl.title must use LLL: localization'
        );
    }

    #[DataProvider('irreTableProvider')]
    public function testIrreTableColumnsUseLocallangForLabels(string $tcaFile): void
    {
        $tca = require $tcaFile;
        foreach ($tca['columns'] as $colName => $colConfig) {
            if ($colName === 'tt_content_uid') {
                continue; // passthrough field has no label
            }
            self::assertArrayHasKey(
                'label',
                $colConfig,
                "Column '$colName' in " . basename($tcaFile) . ' missing label'
            );
            self::assertStringStartsWith(
                'LLL:',
                $colConfig['label'],
                "Column '$colName' label must use LLL: localization"
            );
        }
    }

    // ── tt_content overrides (select items TYPO3 v13 format) ───────────────

    public function testTtContentOverridesFileExists(): void
    {
        self::assertFileExists($this->tcaDir . 'Overrides/tt_content.php');
    }

    public function testSysTemplateOverridesFileExists(): void
    {
        self::assertFileExists($this->tcaDir . 'Overrides/sys_template.php');
    }

    /**
     * Validates that all select items in TCA use TYPO3 v13 associative array format.
     * TYPO3 v13 format: ['label' => '...', 'value' => '...']
     * Deprecated format: ['Label', 'value', ...]
     */
    public function testSelectItemsUseTypo3V13Format(): void
    {
        $ttContentFile = $this->tcaDir . 'Overrides/tt_content.php';
        $content = file_get_contents($ttContentFile);

        // Find all 'items' arrays with select items
        // TYPO3 v13 format: ['label' => $ll . '...', 'value' => '...']
        // We check that no numeric-indexed arrays are used for select items
        preg_match_all("/\['items'\]\s*=\s*\[(.*?)\]/s", $content, $matches);

        // Check that all CType registrations use the v13 format
        preg_match_all("/addTcaSelectItem\(\s*'tt_content',\s*'CType',\s*\[([^\]]+)\]/s", $content, $ctypeMatches);

        foreach ($ctypeMatches[1] as $itemContent) {
            self::assertStringContainsString(
                "'label'",
                $itemContent,
                "CType select item must use TYPO3 v13 format with 'label' key"
            );
            self::assertStringContainsString(
                "'value'",
                $itemContent,
                "CType select item must use TYPO3 v13 format with 'value' key"
            );
        }
    }

    public function testFrameFieldsUseTypo3V13SelectFormat(): void
    {
        $ttContentFile = $this->tcaDir . 'Overrides/tt_content.php';
        $content = file_get_contents($ttContentFile);

        // Check the frame fields (frame_bg, frame_width, frame_spacing)
        $frameFields = ['frame_bg', 'frame_width', 'frame_spacing'];
        foreach ($frameFields as $field) {
            // Find the field definition
            $fieldName = 'tx_ewstemplatehub_' . $field;
            $pos = strpos($content, "'$fieldName'");
            self::assertNotFalse($pos, "Frame field $fieldName not found in tt_content.php");

            // Extract items section for this field
            $fieldSection = substr($content, $pos, 500);
            if (preg_match("/'items'\s*=>\s*\[(.+?)\],\s*\n/s", $fieldSection, $match)) {
                self::assertStringContainsString("'label'", $match[1], "$fieldName items must use 'label' key (TYPO3 v13)");
                self::assertStringContainsString("'value'", $match[1], "$fieldName items must use 'value' key (TYPO3 v13)");
            }
        }
    }

    public function testEwsPaletteIsDefined(): void
    {
        $ttContentFile = $this->tcaDir . 'Overrides/tt_content.php';
        $content = file_get_contents($ttContentFile);

        self::assertStringContainsString(
            "['palettes']['ewsFrame']",
            $content,
            'ewsFrame palette must be defined'
        );
    }

    public function testCTypeGroupIsRegistered(): void
    {
        $ttContentFile = $this->tcaDir . 'Overrides/tt_content.php';
        $content = file_get_contents($ttContentFile);

        self::assertStringContainsString(
            "addTcaSelectItemGroup",
            $content,
            'CType group must be registered via addTcaSelectItemGroup'
        );
        self::assertStringContainsString(
            "'ews'",
            $content,
            "CType group key must be 'ews'"
        );
    }

    // ── IRRE inline config in tt_content ───────────────────────────────────

    public function testInlineConfigsReferenceExistingTables(): void
    {
        $ttContentFile = $this->tcaDir . 'Overrides/tt_content.php';
        $content = file_get_contents($ttContentFile);

        // Extract all foreign_table references
        preg_match_all("/'foreign_table'\s*=>\s*'(tx_ewstemplatehub_\w+)'/", $content, $matches);

        foreach ($matches[1] as $tableName) {
            $tcaFile = $this->tcaDir . $tableName . '.php';
            self::assertFileExists(
                $tcaFile,
                "inline foreign_table '$tableName' has no TCA file at $tcaFile"
            );
        }
    }

    public function testInlineConfigsHaveRequiredSettings(): void
    {
        $ttContentFile = $this->tcaDir . 'Overrides/tt_content.php';
        $content = file_get_contents($ttContentFile);

        // Extract inline config blocks
        preg_match_all("/'type'\s*=>\s*'inline'.*?'foreign_table'\s*=>\s*'(tx_ewstemplatehub_\w+)'.*?'foreign_field'\s*=>\s*'(\w+)'/s", $content, $matches);

        foreach ($matches[2] as $foreignField) {
            self::assertSame(
                'tt_content_uid',
                $foreignField,
                "IRRE foreign_field must be 'tt_content_uid'"
            );
        }
    }

    // ── Data provider ──────────────────────────────────────────────────────

    public static function irreTableProvider(): array
    {
        $tcaDir = EXT_ROOT . 'Configuration/TCA/';
        $tables = [];

        foreach (glob($tcaDir . 'tx_ewstemplatehub_*.php') as $file) {
            $tables[basename($file, '.php')] = [$file];
        }

        return $tables;
    }
}
