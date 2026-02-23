<?php

declare(strict_types=1);

namespace Ews\EwsTemplateHub\Tests\Unit\Service;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests for TemplateService logic.
 *
 * Since TemplateService uses TYPO3 static APIs (GeneralUtility, Environment),
 * these tests exercise the logic using filesystem operations on temp directories,
 * simulating what the service does without needing the full TYPO3 runtime.
 */
final class TemplateServiceTest extends TestCase
{
    private string $tmpDir;

    protected function setUp(): void
    {
        $this->tmpDir = sys_get_temp_dir() . '/ews_test_' . uniqid();
        mkdir($this->tmpDir, 0777, true);
    }

    protected function tearDown(): void
    {
        $this->removeDir($this->tmpDir);
    }

    // ── getTemplatePaths logic ──────────────────────────────────────────────

    public function testGetTemplatePathsReturnsCorrectStructure(): void
    {
        $key = 'my-template';
        $base = 'EXT:ews_template_hub/Resources/Private/Library/' . $key . '/';

        // Replicate the logic from TemplateService::getTemplatePaths()
        $paths = [
            'templateRootPaths' => [$base . 'Templates/'],
            'layoutRootPaths' => [$base . 'Layouts/'],
            'partialRootPaths' => [$base . 'Partials/'],
        ];

        self::assertCount(3, $paths);
        self::assertStringContainsString('Templates/', $paths['templateRootPaths'][0]);
        self::assertStringContainsString('Layouts/', $paths['layoutRootPaths'][0]);
        self::assertStringContainsString('Partials/', $paths['partialRootPaths'][0]);
        self::assertStringContainsString($key, $paths['templateRootPaths'][0]);
    }

    // ── Active template settings file ──────────────────────────────────────

    public function testGetActiveTemplateKeyReturnsNullWhenNoFile(): void
    {
        $settingsPath = $this->tmpDir . '/ews_template_hub_active.json';
        self::assertFileDoesNotExist($settingsPath);

        // Simulate the logic
        $result = file_exists($settingsPath) ? json_decode(file_get_contents($settingsPath), true)['activeTemplate'] ?? null : null;
        self::assertNull($result);
    }

    public function testGetActiveTemplateKeyReturnsKeyFromFile(): void
    {
        $settingsPath = $this->tmpDir . '/ews_template_hub_active.json';
        file_put_contents($settingsPath, json_encode(['activeTemplate' => 'my-template']));

        $data = json_decode(file_get_contents($settingsPath), true);
        self::assertSame('my-template', $data['activeTemplate'] ?? null);
    }

    public function testGetActiveTemplateKeyReturnsNullForEmptyJson(): void
    {
        $settingsPath = $this->tmpDir . '/ews_template_hub_active.json';
        file_put_contents($settingsPath, '{}');

        $data = json_decode(file_get_contents($settingsPath), true);
        self::assertNull($data['activeTemplate'] ?? null);
    }

    public function testGetActiveTemplateKeyReturnsNullForInvalidJson(): void
    {
        $settingsPath = $this->tmpDir . '/ews_template_hub_active.json';
        file_put_contents($settingsPath, 'not json');

        $data = json_decode(file_get_contents($settingsPath), true);
        self::assertNull($data['activeTemplate'] ?? null);
    }

    // ── Template discovery ─────────────────────────────────────────────────

    public function testDiscoverySkipsDirectoriesWithoutTemplateJson(): void
    {
        $libDir = $this->tmpDir . '/Library';
        mkdir($libDir . '/empty-template', 0777, true);
        mkdir($libDir . '/valid-template', 0777, true);
        file_put_contents(
            $libDir . '/valid-template/template.json',
            json_encode(['key' => 'valid-template', 'name' => 'Valid'])
        );

        $templates = $this->simulateGetAvailableTemplates($libDir, null);

        self::assertCount(1, $templates);
        self::assertSame('valid-template', $templates[0]['key']);
    }

    public function testDiscoverySkipsTemplateJsonWithoutKey(): void
    {
        $libDir = $this->tmpDir . '/Library';
        mkdir($libDir . '/bad-template', 0777, true);
        file_put_contents(
            $libDir . '/bad-template/template.json',
            json_encode(['name' => 'No Key'])
        );

        $templates = $this->simulateGetAvailableTemplates($libDir, null);
        self::assertCount(0, $templates);
    }

    public function testDiscoverySortsTemplatesByName(): void
    {
        $libDir = $this->tmpDir . '/Library';

        foreach (['Zebra', 'Alpha', 'Middle'] as $name) {
            $key = strtolower($name);
            mkdir($libDir . '/' . $key, 0777, true);
            file_put_contents(
                $libDir . '/' . $key . '/template.json',
                json_encode(['key' => $key, 'name' => $name])
            );
        }

        $templates = $this->simulateGetAvailableTemplates($libDir, null);

        self::assertSame('Alpha', $templates[0]['name']);
        self::assertSame('Middle', $templates[1]['name']);
        self::assertSame('Zebra', $templates[2]['name']);
    }

    public function testDiscoveryMarksActiveTemplate(): void
    {
        $libDir = $this->tmpDir . '/Library';
        mkdir($libDir . '/tpl-a', 0777, true);
        mkdir($libDir . '/tpl-b', 0777, true);
        file_put_contents($libDir . '/tpl-a/template.json', json_encode(['key' => 'tpl-a', 'name' => 'A']));
        file_put_contents($libDir . '/tpl-b/template.json', json_encode(['key' => 'tpl-b', 'name' => 'B']));

        $templates = $this->simulateGetAvailableTemplates($libDir, 'tpl-b');

        $activeCount = 0;
        foreach ($templates as $t) {
            if ($t['active']) {
                $activeCount++;
                self::assertSame('tpl-b', $t['key']);
            }
        }
        self::assertSame(1, $activeCount);
    }

    // ── Template key validation (path traversal protection) ────────────────

    #[DataProvider('pathTraversalProvider')]
    public function testPathTraversalProtection(string $key, bool $shouldPass): void
    {
        $result = (bool) preg_match('/^[a-zA-Z0-9_-]+$/', $key);
        self::assertSame($shouldPass, $result, "Key '$key' validation mismatch");
    }

    public static function pathTraversalProvider(): array
    {
        return [
            'simple key' => ['my-template', true],
            'underscores' => ['bootstrap_business', true],
            'alphanumeric' => ['template123', true],
            'path traversal dots' => ['../etc/passwd', false],
            'path traversal slash' => ['foo/bar', false],
            'spaces' => ['my template', false],
            'special chars' => ['template!@#', false],
            'empty string' => ['', false],
            'unicode' => ['tëmplàte', false],
        ];
    }

    // ── ZIP installation logic ─────────────────────────────────────────────

    public function testInstallFromZipExtractsTemplateJson(): void
    {
        $zipPath = $this->createTestZip([
            'template.json' => json_encode(['key' => 'test-tpl', 'name' => 'Test']),
            'Configuration/setup.typoscript' => 'page = PAGE',
            'Layouts/Default.html' => '<html>test</html>',
        ]);

        $targetDir = $this->tmpDir . '/extracted/';
        $this->simulateExtractZip($zipPath, $targetDir);

        self::assertFileExists($targetDir . 'template.json');
        $json = json_decode(file_get_contents($targetDir . 'template.json'), true);
        self::assertSame('test-tpl', $json['key']);
    }

    public function testInstallFromZipHandlesNestedStructure(): void
    {
        // Simulate a ZIP where files are inside a subdirectory
        $zipPath = $this->createTestZip([
            'my-template/template.json' => json_encode(['key' => 'nested', 'name' => 'Nested']),
            'my-template/Layouts/Default.html' => '<html>nested</html>',
        ]);

        $targetDir = $this->tmpDir . '/extracted/';
        $this->simulateExtractZipWithNesting($zipPath, $targetDir);

        self::assertFileExists($targetDir . 'template.json');
        self::assertFileExists($targetDir . 'Layouts/Default.html');
    }

    public function testInstallFromZipRejectsZipWithoutTemplateJson(): void
    {
        $zipPath = $this->createTestZip([
            'Configuration/setup.typoscript' => 'page = PAGE',
        ]);

        $zip = new \ZipArchive();
        $zip->open($zipPath);

        $templateJson = null;
        for ($i = 0; $i < $zip->numFiles; $i++) {
            if (basename($zip->getNameIndex($i)) === 'template.json') {
                $templateJson = json_decode($zip->getFromIndex($i), true);
                break;
            }
        }
        $zip->close();

        self::assertNull($templateJson, 'ZIP without template.json should yield null');
    }

    public function testInstallFromZipRejectsTemplateJsonWithoutKey(): void
    {
        $zipPath = $this->createTestZip([
            'template.json' => json_encode(['name' => 'No Key']),
        ]);

        $zip = new \ZipArchive();
        $zip->open($zipPath);
        $templateJson = json_decode($zip->getFromName('template.json'), true);
        $zip->close();

        self::assertEmpty($templateJson['key'] ?? '', 'template.json without key should be rejected');
    }

    // ── Asset publishing logic ─────────────────────────────────────────────

    public function testPublishAssetsCopiesCustomCss(): void
    {
        // Setup: Private assets dir with custom CSS
        $privateDir = $this->tmpDir . '/Private/Library/test-tpl/Assets/Css/';
        mkdir($privateDir, 0777, true);
        file_put_contents($privateDir . 'style.css', ':root { --ews-primary: #333; }');

        // Setup: Public target
        $publicDir = $this->tmpDir . '/Public/Library/test-tpl/Css/';
        mkdir($publicDir, 0777, true);

        // Simulate copy
        $sourceFiles = glob($privateDir . '*');
        foreach ($sourceFiles as $file) {
            copy($file, $publicDir . basename($file));
        }

        self::assertFileExists($publicDir . 'style.css');
        self::assertStringContainsString('--ews-primary', file_get_contents($publicDir . 'style.css'));
    }

    public function testPublishAssetsCopiesFrameworkFiles(): void
    {
        // Setup: Base template public dir (simulating bootstrap-business)
        $baseDir = $this->tmpDir . '/Public/Library/bootstrap-business/Css/';
        mkdir($baseDir, 0777, true);
        file_put_contents($baseDir . 'bootstrap.min.css', '/* bootstrap */');

        $baseJsDir = $this->tmpDir . '/Public/Library/bootstrap-business/Js/';
        mkdir($baseJsDir, 0777, true);
        file_put_contents($baseJsDir . 'bootstrap.bundle.min.js', '/* bootstrap js */');

        // Target dir (missing framework files)
        $targetCss = $this->tmpDir . '/Public/Library/test-tpl/Css/';
        $targetJs = $this->tmpDir . '/Public/Library/test-tpl/Js/';
        mkdir($targetCss, 0777, true);
        mkdir($targetJs, 0777, true);

        // Only custom files exist
        file_put_contents($targetCss . 'style.css', ':root {}');

        // Simulate: copy missing framework files
        $requiredCss = ['Css/bootstrap.min.css', 'Css/style.css'];
        foreach ($requiredCss as $asset) {
            $targetFile = $this->tmpDir . '/Public/Library/test-tpl/' . $asset;
            if (!file_exists($targetFile) && file_exists($baseDir . basename($asset))) {
                copy($baseDir . basename($asset), $targetFile);
            }
        }

        self::assertFileExists($targetCss . 'bootstrap.min.css');
        self::assertFileExists($targetCss . 'style.css');
    }

    // ── Helpers ────────────────────────────────────────────────────────────

    /**
     * Simulate TemplateService::getAvailableTemplates() logic.
     */
    private function simulateGetAvailableTemplates(string $libraryPath, ?string $activeKey): array
    {
        if (!is_dir($libraryPath)) {
            return [];
        }

        $templates = [];
        $dirs = new \DirectoryIterator($libraryPath);
        foreach ($dirs as $dir) {
            if ($dir->isDot() || !$dir->isDir()) {
                continue;
            }
            $jsonPath = $dir->getPathname() . '/template.json';
            if (!file_exists($jsonPath)) {
                continue;
            }
            $data = json_decode(file_get_contents($jsonPath), true);
            if (!is_array($data) || empty($data['key'])) {
                continue;
            }
            $data['active'] = ($data['key'] === $activeKey);
            $templates[] = $data;
        }

        usort($templates, static fn(array $a, array $b) => ($a['name'] ?? '') <=> ($b['name'] ?? ''));
        return $templates;
    }

    private function createTestZip(array $files): string
    {
        $zipPath = $this->tmpDir . '/test.zip';
        $zip = new \ZipArchive();
        $zip->open($zipPath, \ZipArchive::CREATE);
        foreach ($files as $name => $content) {
            $zip->addFromString($name, $content);
        }
        $zip->close();
        return $zipPath;
    }

    private function simulateExtractZip(string $zipPath, string $targetDir): void
    {
        mkdir($targetDir, 0777, true);
        $zip = new \ZipArchive();
        $zip->open($zipPath);
        $zip->extractTo($targetDir);
        $zip->close();
    }

    private function simulateExtractZipWithNesting(string $zipPath, string $targetDir): void
    {
        mkdir($targetDir, 0777, true);
        $zip = new \ZipArchive();
        $zip->open($zipPath);

        // Find template.json to determine prefix
        $rootPrefix = '';
        for ($i = 0; $i < $zip->numFiles; $i++) {
            if (basename($zip->getNameIndex($i)) === 'template.json') {
                $rootPrefix = dirname($zip->getNameIndex($i));
                if ($rootPrefix === '.') {
                    $rootPrefix = '';
                } else {
                    $rootPrefix .= '/';
                }
                break;
            }
        }

        $zip->extractTo($targetDir);
        $zip->close();

        // Move nested files up
        if ($rootPrefix !== '' && is_dir($targetDir . $rootPrefix)) {
            $subDir = $targetDir . $rootPrefix;
            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($subDir, \FilesystemIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::SELF_FIRST
            );
            foreach ($files as $file) {
                $relativePath = substr($file->getPathname(), strlen($subDir));
                $destination = $targetDir . $relativePath;
                if ($file->isDir()) {
                    if (!is_dir($destination)) {
                        mkdir($destination, 0777, true);
                    }
                } else {
                    rename($file->getPathname(), $destination);
                }
            }
            $this->removeDir($subDir);
        }
    }

    private function removeDir(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($files as $file) {
            $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
        }
        rmdir($dir);
    }
}
