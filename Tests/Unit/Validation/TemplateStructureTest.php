<?php

declare(strict_types=1);

namespace Ews\EwsTemplateHub\Tests\Unit\Validation;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Validates the file structure and consistency of every installed template.
 */
final class TemplateStructureTest extends TestCase
{
    private string $libraryDir;
    private string $publicDir;

    protected function setUp(): void
    {
        $this->libraryDir = EXT_ROOT . 'Resources/Private/Library/';
        $this->publicDir = EXT_ROOT . 'Resources/Public/Library/';
    }

    // ── template.json schema ───────────────────────────────────────────────

    #[DataProvider('installedTemplateProvider')]
    public function testTemplateJsonHasRequiredFields(string $templateDir): void
    {
        $jsonPath = $templateDir . '/template.json';
        self::assertFileExists($jsonPath, "template.json missing in $templateDir");

        $data = json_decode(file_get_contents($jsonPath), true);
        self::assertIsArray($data, "template.json is not valid JSON in $templateDir");
        self::assertArrayHasKey('key', $data, "template.json missing 'key' field");
        self::assertArrayHasKey('name', $data, "template.json missing 'name' field");
        self::assertNotEmpty($data['key'], "template.json 'key' must not be empty");
        self::assertNotEmpty($data['name'], "template.json 'name' must not be empty");
    }

    #[DataProvider('installedTemplateProvider')]
    public function testTemplateKeyMatchesDirectory(string $templateDir): void
    {
        $data = json_decode(file_get_contents($templateDir . '/template.json'), true);
        $dirName = basename($templateDir);
        self::assertSame($dirName, $data['key'], "template.json key '{$data['key']}' does not match directory name '$dirName'");
    }

    #[DataProvider('installedTemplateProvider')]
    public function testTemplateJsonHasValidFramework(string $templateDir): void
    {
        $data = json_decode(file_get_contents($templateDir . '/template.json'), true);
        if (isset($data['framework'])) {
            self::assertContains(
                $data['framework'],
                ['bootstrap5', 'tailwind'],
                "template.json has invalid framework: '{$data['framework']}'"
            );
        }
    }

    #[DataProvider('installedTemplateProvider')]
    public function testTemplateJsonAssetsAreArrays(string $templateDir): void
    {
        $data = json_decode(file_get_contents($templateDir . '/template.json'), true);
        if (isset($data['assets'])) {
            self::assertIsArray($data['assets'], "assets must be an array");
            if (isset($data['assets']['css'])) {
                self::assertIsArray($data['assets']['css'], "assets.css must be an array");
            }
            if (isset($data['assets']['js'])) {
                self::assertIsArray($data['assets']['js'], "assets.js must be an array");
            }
        }
    }

    // ── Required directories ───────────────────────────────────────────────

    #[DataProvider('installedTemplateProvider')]
    public function testTemplateHasRequiredDirectories(string $templateDir): void
    {
        $required = ['Configuration', 'Layouts', 'Templates', 'Partials'];
        foreach ($required as $dir) {
            self::assertDirectoryExists(
                $templateDir . '/' . $dir,
                "Required directory '$dir' missing in " . basename($templateDir)
            );
        }
    }

    #[DataProvider('installedTemplateProvider')]
    public function testTemplateHasNavigationPartials(string $templateDir): void
    {
        $navDir = $templateDir . '/Partials/Navigation/';
        self::assertDirectoryExists($navDir, 'Navigation partials directory missing');

        // At minimum, Standard must exist
        self::assertFileExists($navDir . 'Standard.html', 'Standard.html navigation partial missing');
    }

    #[DataProvider('installedTemplateProvider')]
    public function testTemplateHasFooterPartials(string $templateDir): void
    {
        $footerDir = $templateDir . '/Partials/Footer/';
        self::assertDirectoryExists($footerDir, 'Footer partials directory missing');

        // At least one footer layout must exist
        $footerFiles = glob($footerDir . '*.html');
        self::assertNotEmpty($footerFiles, 'No footer partials found');
    }

    // ── Configuration files ────────────────────────────────────────────────

    #[DataProvider('installedTemplateProvider')]
    public function testTemplateHasTypoScriptConfiguration(string $templateDir): void
    {
        self::assertFileExists(
            $templateDir . '/Configuration/setup.typoscript',
            'setup.typoscript missing'
        );
        self::assertFileExists(
            $templateDir . '/Configuration/constants.typoscript',
            'constants.typoscript missing'
        );
    }

    #[DataProvider('installedTemplateProvider')]
    public function testTemplateHasBackendLayouts(string $templateDir): void
    {
        self::assertFileExists(
            $templateDir . '/Configuration/PageTS/BackendLayouts.tsconfig',
            'BackendLayouts.tsconfig missing'
        );
    }

    // ── Fluid files ────────────────────────────────────────────────────────

    #[DataProvider('installedTemplateProvider')]
    public function testTemplateHasDefaultLayout(string $templateDir): void
    {
        self::assertFileExists(
            $templateDir . '/Layouts/Default.html',
            'Default.html layout missing'
        );
    }

    #[DataProvider('installedTemplateProvider')]
    public function testTemplateHasDefaultTemplate(string $templateDir): void
    {
        self::assertFileExists(
            $templateDir . '/Templates/Default.html',
            'Default.html template missing'
        );
    }

    #[DataProvider('installedTemplateProvider')]
    public function testTemplateHasErrorPages(string $templateDir): void
    {
        $errorDir = $templateDir . '/Templates/Error/';
        self::assertFileExists($errorDir . '404.html', '404.html error template missing');
        self::assertFileExists($errorDir . '500.html', '500.html error template missing');
    }

    // ── Public assets ──────────────────────────────────────────────────────

    #[DataProvider('installedTemplateProvider')]
    public function testPublicAssetsExistForReferencedFiles(string $templateDir): void
    {
        $templateKey = basename($templateDir);
        $data = json_decode(file_get_contents($templateDir . '/template.json'), true);
        $publicBase = $this->publicDir . $templateKey . '/';

        if (!isset($data['assets'])) {
            $this->markTestSkipped("No assets defined in template.json for $templateKey");
        }

        $allAssets = array_merge($data['assets']['css'] ?? [], $data['assets']['js'] ?? []);
        foreach ($allAssets as $asset) {
            self::assertFileExists(
                $publicBase . $asset,
                "Public asset '$asset' missing for template '$templateKey'. Expected at: $publicBase$asset"
            );
        }
    }

    #[DataProvider('installedTemplateProvider')]
    public function testSetupTypoScriptReferencesExistingAssets(string $templateDir): void
    {
        $templateKey = basename($templateDir);
        $setupPath = $templateDir . '/Configuration/setup.typoscript';
        $content = file_get_contents($setupPath);

        // Extract all EXT: references
        preg_match_all('/EXT:ews_template_hub\/Resources\/Public\/Library\/' . preg_quote($templateKey) . '\/([^\s]+)/', $content, $matches);

        $publicBase = $this->publicDir . $templateKey . '/';
        foreach ($matches[1] as $relativePath) {
            self::assertFileExists(
                $publicBase . $relativePath,
                "setup.typoscript references '$relativePath' but file does not exist in Public/Library/$templateKey/"
            );
        }
    }

    // ── Layout references existing partials ────────────────────────────────

    #[DataProvider('installedTemplateProvider')]
    public function testLayoutReferencesExistingPartials(string $templateDir): void
    {
        $layoutPath = $templateDir . '/Layouts/Default.html';
        $content = file_get_contents($layoutPath);

        // Extract partial references like: partial="Navigation/{settings.navigation.style}"
        // and static references like: partial="Navigation/Breadcrumb"
        preg_match_all('/partial="([^"]+)"/', $content, $matches);

        foreach ($matches[1] as $partialRef) {
            // Skip dynamic references (contain {})
            if (str_contains($partialRef, '{')) {
                continue;
            }
            self::assertFileExists(
                $templateDir . '/Partials/' . $partialRef . '.html',
                "Layout references partial '$partialRef' but file does not exist"
            );
        }
    }

    // ── Google Fonts URL validation ────────────────────────────────────────

    #[DataProvider('installedTemplateProvider')]
    public function testStyleCssHasValidGoogleFontsUrl(string $templateDir): void
    {
        $templateKey = basename($templateDir);
        $stylePath = $this->publicDir . $templateKey . '/Css/style.css';

        if (!file_exists($stylePath)) {
            $this->markTestSkipped("No style.css in Public dir for $templateKey");
        }

        $content = file_get_contents($stylePath);
        self::assertNotEmpty($content, "style.css must not be empty");

        // Check for malformed Google Fonts URLs (full font-family stack in URL)
        preg_match_all("/@import url\('([^']+)'\)/", $content, $matches);
        foreach ($matches[1] as $url) {
            if (str_contains($url, 'fonts.googleapis.com')) {
                // URL should not contain encoded commas (%2C) — indicates font-family stack was encoded
                self::assertStringNotContainsString(
                    '%2C',
                    $url,
                    "Google Fonts URL contains encoded commas (%2C), suggesting the full font-family stack was used instead of just the font name: $url"
                );
                // URL should not contain 'system-ui' or 'sans-serif'
                self::assertStringNotContainsString(
                    'system-ui',
                    $url,
                    "Google Fonts URL contains 'system-ui' fallback — only the font name should be in the URL: $url"
                );
            }
        }
    }

    // ── CSS variables consistency ──────────────────────────────────────────

    #[DataProvider('installedTemplateProvider')]
    public function testStyleCssDefinesRequiredCssVariables(string $templateDir): void
    {
        $templateKey = basename($templateDir);
        $stylePath = $this->publicDir . $templateKey . '/Css/style.css';

        if (!file_exists($stylePath)) {
            $this->markTestSkipped("No style.css for $templateKey");
        }

        $content = file_get_contents($stylePath);
        $requiredVars = [
            '--ews-primary',
            '--ews-accent',
            '--ews-bg-body',
            '--ews-text-body',
            '--ews-font-family',
            '--ews-font-heading',
        ];

        foreach ($requiredVars as $var) {
            self::assertStringContainsString(
                $var,
                $content,
                "Required CSS variable '$var' not found in style.css of $templateKey"
            );
        }
    }

    // ── Data provider ──────────────────────────────────────────────────────

    public static function installedTemplateProvider(): array
    {
        $libraryDir = EXT_ROOT . 'Resources/Private/Library/';
        $templates = [];

        if (!is_dir($libraryDir)) {
            return [];
        }

        $dirs = new \DirectoryIterator($libraryDir);
        foreach ($dirs as $dir) {
            if ($dir->isDot() || !$dir->isDir()) {
                continue;
            }
            if (file_exists($dir->getPathname() . '/template.json')) {
                $templates[$dir->getFilename()] = [$dir->getPathname()];
            }
        }

        return $templates;
    }
}
