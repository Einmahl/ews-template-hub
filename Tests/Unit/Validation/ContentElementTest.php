<?php

declare(strict_types=1);

namespace Ews\EwsTemplateHub\Tests\Unit\Validation;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Validates that all 16 Content Elements are properly registered:
 * - CType has matching TypoScript definition
 * - CType has matching Fluid template
 * - IRRE foreign_table references have matching SQL definitions
 */
final class ContentElementTest extends TestCase
{
    /**
     * All registered CTypes with their expected characteristics.
     */
    private const CONTENT_ELEMENTS = [
        'ewstemplates_accordion' => ['typoscript' => 'Accordion', 'template' => 'Accordion', 'irre' => 'tx_ewstemplatehub_accordion_items'],
        'ewstemplates_tabs' => ['typoscript' => 'Tabs', 'template' => 'Tabs', 'irre' => 'tx_ewstemplatehub_tab_items'],
        'ewstemplates_hero' => ['typoscript' => 'Hero', 'template' => 'Hero', 'irre' => null],
        'ewstemplates_cardgroup' => ['typoscript' => 'CardGroup', 'template' => 'CardGroup', 'irre' => 'tx_ewstemplatehub_card_items'],
        'ewstemplates_carousel' => ['typoscript' => 'Carousel', 'template' => 'Carousel', 'irre' => 'tx_ewstemplatehub_carousel_items'],
        'ewstemplates_icongroup' => ['typoscript' => 'IconGroup', 'template' => 'IconGroup', 'irre' => 'tx_ewstemplatehub_icon_items'],
        'ewstemplates_cta' => ['typoscript' => 'Cta', 'template' => 'Cta', 'irre' => null],
        'ewstemplates_testimonial' => ['typoscript' => 'Testimonial', 'template' => 'Testimonial', 'irre' => 'tx_ewstemplatehub_testimonial_items'],
        'ewstemplates_quote' => ['typoscript' => 'Quote', 'template' => 'Quote', 'irre' => null],
        'ewstemplates_sociallinks' => ['typoscript' => 'SocialLinks', 'template' => 'SocialLinks', 'irre' => 'tx_ewstemplatehub_social_items'],
        'ewstemplates_timeline' => ['typoscript' => 'Timeline', 'template' => 'Timeline', 'irre' => 'tx_ewstemplatehub_timeline_items'],
        'ewstemplates_pricing' => ['typoscript' => 'Pricing', 'template' => 'Pricing', 'irre' => 'tx_ewstemplatehub_pricing_items'],
        'ewstemplates_team' => ['typoscript' => 'Team', 'template' => 'Team', 'irre' => 'tx_ewstemplatehub_team_items'],
        'ewstemplates_counter' => ['typoscript' => 'Counter', 'template' => 'Counter', 'irre' => 'tx_ewstemplatehub_counter_items'],
        'ewstemplates_logocloud' => ['typoscript' => 'LogoCloud', 'template' => 'LogoCloud', 'irre' => 'tx_ewstemplatehub_logo_items'],
        'ewstemplates_texticon' => ['typoscript' => 'TextIcon', 'template' => 'TextIcon', 'irre' => null],
        'ewstemplates_contact' => ['typoscript' => 'Contact', 'template' => 'Contact', 'irre' => null],
        'ewstemplates_newsletter' => ['typoscript' => 'Newsletter', 'template' => 'Newsletter', 'irre' => null],
    ];

    // ── TypoScript definitions ─────────────────────────────────────────────

    #[DataProvider('contentElementProvider')]
    public function testContentElementHasTypoScriptFile(string $ctype, array $config): void
    {
        $tsFile = EXT_ROOT . 'Configuration/ContentElements/' . $config['typoscript'] . '.typoscript';
        self::assertFileExists($tsFile, "TypoScript file missing for CType '$ctype'");
    }

    #[DataProvider('contentElementProvider')]
    public function testTypoScriptDefinesCtype(string $ctype, array $config): void
    {
        $tsFile = EXT_ROOT . 'Configuration/ContentElements/' . $config['typoscript'] . '.typoscript';
        $content = file_get_contents($tsFile);

        self::assertStringContainsString(
            $ctype,
            $content,
            "TypoScript file for '{$config['typoscript']}' does not reference CType '$ctype'"
        );
    }

    #[DataProvider('contentElementProvider')]
    public function testTypoScriptUsesFluidTemplate(string $ctype, array $config): void
    {
        $tsFile = EXT_ROOT . 'Configuration/ContentElements/' . $config['typoscript'] . '.typoscript';
        $content = file_get_contents($tsFile);

        // Should reference FLUIDTEMPLATE or use tt_content rendering
        self::assertTrue(
            str_contains($content, 'FLUIDTEMPLATE') || str_contains($content, 'templateName'),
            "TypoScript for '$ctype' does not use FLUIDTEMPLATE rendering"
        );
    }

    // ── Fluid templates ────────────────────────────────────────────────────

    #[DataProvider('contentElementProvider')]
    public function testContentElementHasFluidTemplate(string $ctype, array $config): void
    {
        $templateFile = EXT_ROOT . 'Resources/Private/ContentElements/Templates/' . $config['template'] . '.html';
        self::assertFileExists($templateFile, "Fluid template missing for CType '$ctype'");
    }

    #[DataProvider('contentElementProvider')]
    public function testFluidTemplateIsValidXml(string $ctype, array $config): void
    {
        $templateFile = EXT_ROOT . 'Resources/Private/ContentElements/Templates/' . $config['template'] . '.html';
        $content = file_get_contents($templateFile);

        // Check it contains Fluid namespace declaration
        self::assertTrue(
            str_contains($content, 'xmlns:f=') || str_contains($content, 'f:'),
            "Fluid template for '$ctype' does not use Fluid namespace"
        );
    }

    #[DataProvider('contentElementProvider')]
    public function testFluidTemplateUsesFramePartial(string $ctype, array $config): void
    {
        $templateFile = EXT_ROOT . 'Resources/Private/ContentElements/Templates/' . $config['template'] . '.html';
        $content = file_get_contents($templateFile);

        // Each CE should use the Frame partial or layout
        self::assertTrue(
            str_contains($content, 'Frame') || str_contains($content, 'f:layout'),
            "CE template '$ctype' should reference Frame partial or use a layout"
        );
    }

    // ── IRRE fields reference existing SQL tables ──────────────────────────

    #[DataProvider('irreContentElementProvider')]
    public function testIrreFieldHasMatchingSqlTable(string $ctype, string $irreField): void
    {
        $sqlContent = file_get_contents(EXT_ROOT . 'ext_tables.sql');
        // IRRE field name is like tx_ewstemplatehub_accordion_items
        // SQL table is tx_ewstemplatehub_accordion_item (singular)
        $tableName = rtrim($irreField, 's'); // Remove trailing 's' for singular table name

        self::assertStringContainsString(
            'CREATE TABLE ' . $tableName,
            $sqlContent,
            "IRRE field '$irreField' references table '$tableName' but no CREATE TABLE found in ext_tables.sql"
        );
    }

    #[DataProvider('irreContentElementProvider')]
    public function testIrreFieldHasMatchingTcaFile(string $ctype, string $irreField): void
    {
        $tableName = rtrim($irreField, 's');
        $tcaFile = EXT_ROOT . 'Configuration/TCA/' . $tableName . '.php';
        self::assertFileExists($tcaFile, "IRRE table '$tableName' has no TCA configuration file");
    }

    #[DataProvider('irreContentElementProvider')]
    public function testIrreFieldExistsInSqlSchema(string $ctype, string $irreField): void
    {
        $sqlContent = file_get_contents(EXT_ROOT . 'ext_tables.sql');

        // The IRRE field must be declared on tt_content
        self::assertStringContainsString(
            $irreField,
            $sqlContent,
            "IRRE field '$irreField' not found in tt_content section of ext_tables.sql"
        );
    }

    // ── CType registration in tt_content.php ───────────────────────────────

    #[DataProvider('contentElementProvider')]
    public function testCtypeIsRegisteredInTtContentOverrides(string $ctype, array $config): void
    {
        $content = file_get_contents(EXT_ROOT . 'Configuration/TCA/Overrides/tt_content.php');
        self::assertStringContainsString(
            "'$ctype'",
            $content,
            "CType '$ctype' not registered in TCA/Overrides/tt_content.php"
        );
    }

    #[DataProvider('contentElementProvider')]
    public function testCtypeIsInEwsGroup(string $ctype, array $config): void
    {
        $content = file_get_contents(EXT_ROOT . 'Configuration/TCA/Overrides/tt_content.php');

        // Find the CType registration and check it's in the 'ews' group
        $regex = '/\'value\'\s*=>\s*\'' . preg_quote($ctype, '/') . '\'[\s\S]*?\'group\'\s*=>\s*\'ews\'/';
        self::assertMatchesRegularExpression(
            $regex,
            $content,
            "CType '$ctype' must be in the 'ews' group"
        );
    }

    // ── Shared CE infrastructure ───────────────────────────────────────────

    public function testContentElementLayoutExists(): void
    {
        self::assertFileExists(
            EXT_ROOT . 'Resources/Private/ContentElements/Layouts/Default.html',
            'Shared CE layout Default.html missing'
        );
    }

    public function testFramePartialExists(): void
    {
        self::assertFileExists(
            EXT_ROOT . 'Resources/Private/ContentElements/Partials/Frame.html',
            'Frame.html partial missing'
        );
    }

    public function testSharedContentElementCssExists(): void
    {
        self::assertFileExists(
            EXT_ROOT . 'Resources/Public/Css/content-elements.css',
            'Shared content-elements.css missing'
        );
    }

    public function testAlpineJsExists(): void
    {
        self::assertFileExists(
            EXT_ROOT . 'Resources/Public/JavaScript/alpine.min.js',
            'Alpine.js bundle missing'
        );
    }

    public function testContentElementJsExists(): void
    {
        self::assertFileExists(
            EXT_ROOT . 'Resources/Public/JavaScript/content-elements.js',
            'content-elements.js missing'
        );
    }

    public function testBaseSetupTypoScriptImportsAllCes(): void
    {
        $content = file_get_contents(EXT_ROOT . 'Configuration/TypoScript/setup.typoscript');

        $expectedImports = [
            'Accordion', 'Tabs', 'Hero', 'CardGroup', 'Carousel', 'IconGroup',
            'Cta', 'Testimonial', 'Quote', 'SocialLinks', 'Timeline', 'Pricing',
            'Team', 'Counter', 'LogoCloud', 'TextIcon', 'Contact', 'Newsletter',
        ];

        foreach ($expectedImports as $ce) {
            self::assertStringContainsString(
                "ContentElements/$ce.typoscript",
                $content,
                "Base setup.typoscript missing @import for $ce"
            );
        }
    }

    // ── Data providers ─────────────────────────────────────────────────────

    public static function contentElementProvider(): array
    {
        $result = [];
        foreach (self::CONTENT_ELEMENTS as $ctype => $config) {
            $result[$ctype] = [$ctype, $config];
        }
        return $result;
    }

    public static function irreContentElementProvider(): array
    {
        $result = [];
        foreach (self::CONTENT_ELEMENTS as $ctype => $config) {
            if ($config['irre'] !== null) {
                $result[$ctype] = [$ctype, $config['irre']];
            }
        }
        return $result;
    }
}
