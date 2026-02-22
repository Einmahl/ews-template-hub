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

        return ['success' => true, 'key' => $templateKey, 'name' => $templateJson['name'] ?? $templateKey];
    }

    private function getSettingsFilePath(): string
    {
        return Environment::getVarPath() . '/' . self::SETTINGS_FILE;
    }
}
