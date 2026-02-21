<?php

declare(strict_types=1);

namespace Ews\EwsTemplateHub\Service;

use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
use TYPO3\CMS\Core\Core\Environment;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Core\Utility\GeneralUtility;

final class TemplateService
{
    private const LIBRARY_PATH = 'EXT:ews_template_hub/Resources/Private/Library/library.json';
    private const SETTINGS_FILE = 'ews_template_hub_active.json';

    public function getAvailableTemplates(): array
    {
        $libraryPath = GeneralUtility::getFileAbsFileName(self::LIBRARY_PATH);

        if (!file_exists($libraryPath)) {
            return [];
        }

        $json = file_get_contents($libraryPath);
        $data = json_decode($json, true);

        if (!is_array($data) || !isset($data['templates'])) {
            return [];
        }

        $activeTemplate = $this->getActiveTemplateKey();

        return array_map(static function (array $template) use ($activeTemplate) {
            $template['active'] = ($template['key'] === $activeTemplate);
            return $template;
        }, $data['templates']);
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
        return [
            'templateRootPaths' => [
                'EXT:ews_template_hub/Resources/Private/Library/' . $templateKey . '/Templates/',
            ],
            'layoutRootPaths' => [
                'EXT:ews_template_hub/Resources/Private/Library/' . $templateKey . '/Layouts/',
            ],
            'partialRootPaths' => [
                'EXT:ews_template_hub/Resources/Private/Library/' . $templateKey . '/Partials/',
            ],
        ];
    }

    private function getSettingsFilePath(): string
    {
        return Environment::getVarPath() . '/' . self::SETTINGS_FILE;
    }
}
