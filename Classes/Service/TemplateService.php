<?php

declare(strict_types=1);

namespace Ews\EwsTemplateHub\Service;

use TYPO3\CMS\Core\Core\Environment;
use TYPO3\CMS\Core\Utility\GeneralUtility;

final class TemplateService
{
    private const LIBRARY_DIR = 'EXT:ews_template_hub/Resources/Private/Library/';
    private const SETTINGS_FILE = 'ews_template_hub_active.json';

    public function getAvailableTemplates(): array
    {
        $libraryPath = GeneralUtility::getFileAbsFileName(self::LIBRARY_DIR);

        if (!is_dir($libraryPath)) {
            return [];
        }

        $templates = [];
        $activeTemplate = $this->getActiveTemplateKey();

        $directories = new \DirectoryIterator($libraryPath);
        foreach ($directories as $dir) {
            if ($dir->isDot() || !$dir->isDir()) {
                continue;
            }

            $templateJsonPath = $dir->getPathname() . '/template.json';
            if (!file_exists($templateJsonPath)) {
                continue;
            }

            $data = json_decode(file_get_contents($templateJsonPath), true);
            if (!is_array($data) || empty($data['key'])) {
                continue;
            }

            $data['active'] = ($data['key'] === $activeTemplate);
            $data['basePath'] = self::LIBRARY_DIR . $data['key'] . '/';
            $templates[] = $data;
        }

        usort($templates, static fn(array $a, array $b) => ($a['name'] ?? '') <=> ($b['name'] ?? ''));

        return $templates;
    }

    public function getActiveTemplateKey(): ?string
    {
        $settingsPath = $this->getSettingsFilePath();

        if (!file_exists($settingsPath)) {
            return null;
        }

        $data = json_decode(file_get_contents($settingsPath), true);
        return $data['activeTemplate'] ?? null;
    }

    public function getActiveTemplate(): ?array
    {
        $activeKey = $this->getActiveTemplateKey();
        if ($activeKey === null) {
            return null;
        }

        foreach ($this->getAvailableTemplates() as $template) {
            if ($template['key'] === $activeKey) {
                // Enrich with colors/typography parsed from style.css if missing
                if (empty($template['colors'])) {
                    $template['colors'] = $this->parseColorsFromCss($activeKey);
                }
                if (empty($template['typography'])) {
                    $template['typography'] = $this->parseTypographyFromCss($activeKey);
                }
                return $template;
            }
        }

        return null;
    }

    public function activateTemplate(string $templateKey): bool
    {
        $templates = $this->getAvailableTemplates();
        $found = false;

        foreach ($templates as $template) {
            if ($template['key'] === $templateKey) {
                $found = true;
                break;
            }
        }

        if (!$found) {
            return false;
        }

        $settingsPath = $this->getSettingsFilePath();
        $settingsDir = dirname($settingsPath);

        if (!is_dir($settingsDir)) {
            GeneralUtility::mkdir_deep($settingsDir);
        }

        $data = json_encode(['activeTemplate' => $templateKey], JSON_PRETTY_PRINT);
        return (bool)file_put_contents($settingsPath, $data);
    }

    public function getTemplatePaths(string $templateKey): array
    {
        $base = self::LIBRARY_DIR . $templateKey . '/';
        return [
            'templateRootPaths' => [$base . 'Templates/'],
            'layoutRootPaths' => [$base . 'Layouts/'],
            'partialRootPaths' => [$base . 'Partials/'],
        ];
    }

    public function installFromZip(string $zipFilePath): array
    {
        $libraryPath = GeneralUtility::getFileAbsFileName(self::LIBRARY_DIR);

        $zip = new \ZipArchive();
        if ($zip->open($zipFilePath) !== true) {
            return ['success' => false, 'error' => 'ZIP-Datei konnte nicht geöffnet werden.'];
        }

        // Find template.json in the ZIP to determine the template key
        $templateJson = null;
        $rootPrefix = '';

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            if (basename($name) === 'template.json') {
                $templateJson = json_decode($zip->getFromIndex($i), true);
                $rootPrefix = dirname($name);
                if ($rootPrefix === '.') {
                    $rootPrefix = '';
                } else {
                    $rootPrefix .= '/';
                }
                break;
            }
        }

        if (!$templateJson || empty($templateJson['key'])) {
            $zip->close();
            return ['success' => false, 'error' => 'Keine gültige template.json in der ZIP-Datei gefunden.'];
        }

        $templateKey = $templateJson['key'];
        $targetDir = $libraryPath . $templateKey . '/';

        if (is_dir($targetDir)) {
            GeneralUtility::rmdir($targetDir, true);
        }

        GeneralUtility::mkdir_deep($targetDir);
        $zip->extractTo($targetDir);
        $zip->close();

        // If files were extracted into a subdirectory, move them up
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
                    GeneralUtility::mkdir_deep($destination);
                } else {
                    rename($file->getPathname(), $destination);
                }
            }
            GeneralUtility::rmdir($subDir, true);
        }

        // Publish assets from Private/Library/{key}/Assets/ to Public/Library/{key}/
        $this->publishAssets($templateKey, $templateJson);

        return ['success' => true, 'key' => $templateKey, 'name' => $templateJson['name'] ?? $templateKey];
    }

    /**
     * Copy template assets to the Public directory and ensure framework files are present.
     */
    private function publishAssets(string $templateKey, array $templateJson): void
    {
        $extPath = GeneralUtility::getFileAbsFileName('EXT:ews_template_hub/');
        $privateAssetsDir = $extPath . 'Resources/Private/Library/' . $templateKey . '/Assets/';
        $publicDir = $extPath . 'Resources/Public/Library/' . $templateKey . '/';

        // Create public directories
        GeneralUtility::mkdir_deep($publicDir . 'Css');
        GeneralUtility::mkdir_deep($publicDir . 'Js');

        // Copy custom CSS/JS/Images from the ZIP's Assets directory
        if (is_dir($privateAssetsDir . 'Css')) {
            $this->copyDirectory($privateAssetsDir . 'Css', $publicDir . 'Css');
        }
        if (is_dir($privateAssetsDir . 'Js')) {
            $this->copyDirectory($privateAssetsDir . 'Js', $publicDir . 'Js');
        }
        if (is_dir($privateAssetsDir . 'Images')) {
            $this->copyDirectory($privateAssetsDir . 'Images', $publicDir . 'Images');
        }

        // Determine framework source for framework files
        $framework = $templateJson['framework'] ?? 'bootstrap5';
        $frameworkDir = $framework === 'bootstrap5' ? 'bootstrap5' : 'tailwind';
        $frameworkPublicDir = $extPath . 'Resources/Public/Frameworks/' . $frameworkDir . '/';

        // Copy missing framework files from Frameworks directory
        $requiredAssets = array_merge(
            $templateJson['assets']['css'] ?? [],
            $templateJson['assets']['js'] ?? []
        );

        foreach ($requiredAssets as $asset) {
            $targetFile = $publicDir . $asset;
            if (!file_exists($targetFile) && file_exists($frameworkPublicDir . $asset)) {
                $targetSubDir = dirname($targetFile);
                if (!is_dir($targetSubDir)) {
                    GeneralUtility::mkdir_deep($targetSubDir);
                }
                copy($frameworkPublicDir . $asset, $targetFile);
            }
        }

        // Auto-copy all framework files if template.json has no assets section
        if (empty($templateJson['assets'])) {
            if (is_dir($frameworkPublicDir . 'Css')) {
                foreach (glob($frameworkPublicDir . 'Css/*.css') as $cssFile) {
                    $target = $publicDir . 'Css/' . basename($cssFile);
                    if (!file_exists($target)) {
                        copy($cssFile, $target);
                    }
                }
            }
            if (is_dir($frameworkPublicDir . 'Js')) {
                foreach (glob($frameworkPublicDir . 'Js/*.js') as $jsFile) {
                    $target = $publicDir . 'Js/' . basename($jsFile);
                    if (!file_exists($target)) {
                        copy($jsFile, $target);
                    }
                }
            }
        }

        // Copy font files if they exist in the framework
        $frameworkFontsDir = $frameworkPublicDir . 'Css/fonts/';
        $targetFontsDir = $publicDir . 'Css/fonts/';
        if (is_dir($frameworkFontsDir) && !is_dir($targetFontsDir)) {
            $this->copyDirectory($frameworkFontsDir, $targetFontsDir);
        }

        // Copy preview image if present in the ZIP's Assets/Images directory
        $previewCandidates = ['preview.svg', 'preview.png', 'preview.jpg'];
        foreach ($previewCandidates as $candidate) {
            $previewSource = $privateAssetsDir . 'Images/' . $candidate;
            if (file_exists($previewSource)) {
                copy($previewSource, $publicDir . $candidate);
                break;
            }
        }
    }

    /**
     * Recursively copy a directory.
     */
    private function copyDirectory(string $source, string $destination): void
    {
        if (!is_dir($source)) {
            return;
        }

        GeneralUtility::mkdir_deep($destination);

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($source, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $item) {
            $relativePath = substr($item->getPathname(), strlen($source));
            $target = $destination . $relativePath;
            if ($item->isDir()) {
                GeneralUtility::mkdir_deep($target);
            } else {
                copy($item->getPathname(), $target);
            }
        }
    }

    /**
     * Get custom overrides for a template (CSS variables, nav style, footer layout).
     */
    public function getTemplateSettings(string $templateKey): array
    {
        $path = $this->getTemplateSettingsPath($templateKey);
        if (!file_exists($path)) {
            return [];
        }
        $data = json_decode(file_get_contents($path), true);
        return is_array($data) ? $data : [];
    }

    /**
     * Save custom overrides for a template.
     */
    public function saveTemplateSettings(string $templateKey, array $settings): bool
    {
        if (!preg_match('/^[a-zA-Z0-9_-]+$/', $templateKey)) {
            return false;
        }

        $dir = Environment::getVarPath() . '/ews_template_hub/';
        if (!is_dir($dir)) {
            GeneralUtility::mkdir_deep($dir);
        }

        $json = json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $result = file_put_contents($this->getTemplateSettingsPath($templateKey), $json);

        if ($result !== false) {
            $this->generateOverrideCss($templateKey, $settings);
            $this->generateOverrideTypoScript($templateKey, $settings);
        }

        return $result !== false;
    }

    /**
     * Generate a CSS override file from template settings.
     */
    private function generateOverrideCss(string $templateKey, array $settings): void
    {
        $cssVarMap = [
            'primary' => '--ews-primary',
            'primaryLight' => '--ews-primary-light',
            'primaryDark' => '--ews-primary-dark',
            'accent' => '--ews-accent',
            'accentHover' => '--ews-accent-hover',
            'bodyBackground' => '--ews-bg-body',
            'cardBackground' => '--ews-bg-card',
            'footerBackground' => '--ews-bg-footer',
            'textBody' => '--ews-text-body',
            'textHeading' => '--ews-text-heading',
            'textMuted' => '--ews-text-muted',
            'textNav' => '--ews-text-nav',
            'textFooter' => '--ews-text-footer',
            'textFooterHeading' => '--ews-text-footer-heading',
            'fontFamily' => '--ews-font-family',
            'headingFontFamily' => '--ews-font-heading',
            'baseFontSize' => '--ews-font-size-base',
            'lineHeight' => '--ews-line-height',
            'logoMaxHeight' => '--ews-logo-max-height',
            'navHeight' => '--ews-nav-height',
            'containerMax' => '--ews-container-max',
            'sectionPadding' => '--ews-section-padding',
            'borderRadius' => '--ews-radius',
            'borderRadiusLg' => '--ews-radius-lg',
        ];

        $lines = [];
        $colors = $settings['colors'] ?? [];
        $typography = $settings['typography'] ?? [];
        $layout = $settings['layout'] ?? [];
        $logo = $settings['logo'] ?? [];

        $allValues = array_merge($colors, $typography, $layout, $logo);

        foreach ($allValues as $key => $value) {
            if (!empty($value) && isset($cssVarMap[$key])) {
                $lines[] = '    ' . $cssVarMap[$key] . ': ' . $value . ';';
            }
        }

        if (empty($lines)) {
            // Remove override file if no settings
            $cssPath = $this->getOverrideCssPath($templateKey);
            if (file_exists($cssPath)) {
                unlink($cssPath);
            }
            return;
        }

        $css = "/* Auto-generated by EWS Template Hub - Do not edit manually */\n";
        $css .= ":root {\n" . implode("\n", $lines) . "\n}\n";

        $cssPath = $this->getOverrideCssPath($templateKey);
        $cssDir = dirname($cssPath);
        if (!is_dir($cssDir)) {
            GeneralUtility::mkdir_deep($cssDir);
        }
        file_put_contents($cssPath, $css);
    }

    /**
     * Generate a TypoScript override file for non-CSS settings (nav style, footer layout).
     */
    private function generateOverrideTypoScript(string $templateKey, array $settings): void
    {
        $layout = $settings['layout'] ?? [];
        $navStyle = $layout['navigationStyle'] ?? '';
        $footerLayout = $layout['footerLayout'] ?? '';

        if ($navStyle === '' && $footerLayout === '') {
            $tsPath = $this->getOverrideTypoScriptPath($templateKey);
            if (file_exists($tsPath)) {
                unlink($tsPath);
            }
            return;
        }

        $lines = ["# Auto-generated by EWS Template Hub - Do not edit manually"];

        // Determine TypoScript prefix from template.json
        $templateJsonPath = GeneralUtility::getFileAbsFileName(
            'EXT:ews_template_hub/Resources/Private/Library/' . $templateKey . '/template.json'
        );
        $prefix = 'plugin.tx_ewstemplatehub_bootstrap';
        if (file_exists($templateJsonPath)) {
            $data = json_decode((string)file_get_contents($templateJsonPath), true);
            $framework = $data['framework'] ?? 'bootstrap5';
            $prefix = $framework === 'bootstrap5'
                ? 'plugin.tx_ewstemplatehub_bootstrap'
                : 'plugin.tx_ewstemplatehub_tailwind';
        }

        if ($navStyle !== '') {
            $lines[] = $prefix . '.settings.navigation.style = ' . $navStyle;
        }
        if ($footerLayout !== '') {
            $lines[] = $prefix . '.settings.footer.layout = ' . $footerLayout;
        }

        $tsContent = implode("\n", $lines) . "\n";
        $tsPath = $this->getOverrideTypoScriptPath($templateKey);
        $tsDir = dirname($tsPath);
        if (!is_dir($tsDir)) {
            GeneralUtility::mkdir_deep($tsDir);
        }
        file_put_contents($tsPath, $tsContent);
    }

    /**
     * Get the path to the override TypoScript file for a template.
     */
    public function getOverrideTypoScriptPath(string $templateKey): string
    {
        return Environment::getVarPath() . '/ews_template_hub/' . $templateKey . '_override.typoscript';
    }

    /**
     * Get the path to the override CSS file for a template.
     */
    public function getOverrideCssPath(string $templateKey): string
    {
        $extPath = GeneralUtility::getFileAbsFileName('EXT:ews_template_hub/');
        return $extPath . 'Resources/Public/Library/' . $templateKey . '/Css/override.css';
    }

    /**
     * Check if a template has an override CSS file.
     */
    public function hasOverrideCss(string $templateKey): bool
    {
        return file_exists($this->getOverrideCssPath($templateKey));
    }

    /**
     * Parse color CSS variables from a template's style.css.
     */
    private function parseColorsFromCss(string $templateKey): array
    {
        $cssVarMap = [
            '--ews-primary' => 'primary',
            '--ews-primary-light' => 'primaryLight',
            '--ews-primary-dark' => 'primaryDark',
            '--ews-accent' => 'accent',
            '--ews-accent-hover' => 'accentHover',
            '--ews-bg-body' => 'bodyBackground',
            '--ews-bg-card' => 'cardBackground',
            '--ews-bg-footer' => 'footerBackground',
            '--ews-text-body' => 'textBody',
            '--ews-text-heading' => 'textHeading',
            '--ews-text-muted' => 'textMuted',
            '--ews-text-nav' => 'textNav',
            '--ews-text-footer' => 'textFooter',
            '--ews-text-footer-heading' => 'textFooterHeading',
        ];

        return $this->parseCssVariables($templateKey, $cssVarMap);
    }

    /**
     * Parse typography CSS variables from a template's style.css.
     */
    private function parseTypographyFromCss(string $templateKey): array
    {
        $cssVarMap = [
            '--ews-font-family' => 'fontFamily',
            '--ews-font-heading' => 'headingFontFamily',
            '--ews-font-size-base' => 'baseFontSize',
            '--ews-line-height' => 'lineHeight',
        ];

        return $this->parseCssVariables($templateKey, $cssVarMap);
    }

    /**
     * Parse specific CSS custom properties from a template's style.css.
     *
     * @param array<string, string> $cssVarMap Maps CSS variable names to JSON keys
     * @return array<string, string>
     */
    private function parseCssVariables(string $templateKey, array $cssVarMap): array
    {
        $styleCssPath = GeneralUtility::getFileAbsFileName(
            'EXT:ews_template_hub/Resources/Public/Library/' . $templateKey . '/Css/style.css'
        );

        if (!$styleCssPath || !file_exists($styleCssPath)) {
            return [];
        }

        $css = file_get_contents($styleCssPath);
        $result = [];

        foreach ($cssVarMap as $cssVar => $jsonKey) {
            // Match: --ews-variable: value;
            if (preg_match('/' . preg_quote($cssVar, '/') . '\s*:\s*([^;]+);/', $css, $match)) {
                $result[$jsonKey] = trim($match[1]);
            }
        }

        return $result;
    }

    private function getTemplateSettingsPath(string $templateKey): string
    {
        return Environment::getVarPath() . '/ews_template_hub/' . $templateKey . '_settings.json';
    }

    public function deleteTemplate(string $templateKey): array
    {
        // Validate key format (prevent path traversal)
        if (!preg_match('/^[a-zA-Z0-9_-]+$/', $templateKey)) {
            return ['success' => false, 'error' => 'Ungültiger Template-Key.'];
        }

        $extPath = GeneralUtility::getFileAbsFileName('EXT:ews_template_hub/');
        $privateDir = $extPath . 'Resources/Private/Library/' . $templateKey . '/';
        $publicDir = $extPath . 'Resources/Public/Library/' . $templateKey . '/';

        if (!is_dir($privateDir)) {
            return ['success' => false, 'error' => 'Template "' . $templateKey . '" wurde nicht gefunden.'];
        }

        // If the deleted template is the active one, clear the active setting
        if ($this->getActiveTemplateKey() === $templateKey) {
            $settingsPath = $this->getSettingsFilePath();
            if (file_exists($settingsPath)) {
                unlink($settingsPath);
            }
        }

        // Remove private library directory
        GeneralUtility::rmdir($privateDir, true);

        // Remove published public assets
        if (is_dir($publicDir)) {
            GeneralUtility::rmdir($publicDir, true);
        }

        return ['success' => true];
    }

    private function getSettingsFilePath(): string
    {
        return Environment::getVarPath() . '/' . self::SETTINGS_FILE;
    }
}
