<?php

declare(strict_types=1);

namespace Ews\EwsTemplateHub\Controller;

use Ews\EwsTemplateHub\Service\TemplateService;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Backend\Template\ModuleTemplateFactory;
use TYPO3\CMS\Core\Cache\CacheManager;
use TYPO3\CMS\Core\Type\ContextualFeedbackSeverity;
use TYPO3\CMS\Core\Page\PageRenderer;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;

final class TemplateController extends ActionController
{
    public function __construct(
        private readonly TemplateService $templateService,
        private readonly ModuleTemplateFactory $moduleTemplateFactory,
    ) {}

    public function listAction(): ResponseInterface
    {
        $templates = $this->templateService->getAvailableTemplates();

        GeneralUtility::makeInstance(PageRenderer::class)
            ->addJsFooterFile('EXT:ews_template_hub/Resources/Public/JavaScript/backend-module.js');

        $moduleTemplate = $this->moduleTemplateFactory->create($this->request);
        $moduleTemplate->assignMultiple([
            'templates' => $templates,
        ]);

        return $moduleTemplate->renderResponse('Template/List');
    }

    public function activateAction(string $templateKey): ResponseInterface
    {
        $success = $this->templateService->activateTemplate($templateKey);

        if ($success) {
            $this->flushCaches();
            $this->addFlashMessage(
                'Template "' . $templateKey . '" wurde aktiviert.',
                'Template aktiviert',
                ContextualFeedbackSeverity::OK,
            );
        } else {
            $this->addFlashMessage(
                'Template "' . $templateKey . '" konnte nicht aktiviert werden.',
                'Fehler',
                ContextualFeedbackSeverity::ERROR,
            );
        }

        return $this->redirect('list');
    }

    public function uploadAction(): ResponseInterface
    {
        $uploadedFiles = $_FILES['tx_ewstemplatehub_ews_templatehub'] ?? null;

        if (!$uploadedFiles || empty($uploadedFiles['tmp_name']['zipFile'])) {
            $this->addFlashMessage(
                'Bitte eine ZIP-Datei auswählen.',
                'Keine Datei',
                ContextualFeedbackSeverity::WARNING,
            );
            return $this->redirect('list');
        }

        $tmpFile = $uploadedFiles['tmp_name']['zipFile'];
        $fileName = $uploadedFiles['name']['zipFile'];

        if (!str_ends_with(strtolower($fileName), '.zip')) {
            $this->addFlashMessage(
                'Nur ZIP-Dateien sind erlaubt.',
                'Falsches Format',
                ContextualFeedbackSeverity::ERROR,
            );
            return $this->redirect('list');
        }

        $result = $this->templateService->installFromZip($tmpFile);

        if ($result['success']) {
            $this->addFlashMessage(
                'Template "' . $result['name'] . '" wurde erfolgreich installiert.',
                'Template installiert',
                ContextualFeedbackSeverity::OK,
            );
        } else {
            $this->addFlashMessage(
                $result['error'],
                'Fehler beim Upload',
                ContextualFeedbackSeverity::ERROR,
            );
        }

        return $this->redirect('list');
    }

    public function deleteAction(string $templateKey): ResponseInterface
    {
        $result = $this->templateService->deleteTemplate($templateKey);

        if ($result['success']) {
            $this->flushCaches();
            $this->addFlashMessage(
                'Template "' . $templateKey . '" wurde gelöscht.',
                'Template gelöscht',
                ContextualFeedbackSeverity::OK,
            );
        } else {
            $this->addFlashMessage(
                $result['error'],
                'Fehler beim Löschen',
                ContextualFeedbackSeverity::ERROR,
            );
        }

        return $this->redirect('list');
    }

    public function settingsAction(): ResponseInterface
    {
        $activeTemplate = $this->templateService->getActiveTemplate();
        if (!$activeTemplate) {
            $this->addFlashMessage(
                'Bitte zuerst ein Template aktivieren.',
                'Kein aktives Template',
                ContextualFeedbackSeverity::WARNING,
            );
            return $this->redirect('list');
        }

        $settings = $this->templateService->getTemplateSettings($activeTemplate['key']);

        // Merge template defaults so the form shows current effective values
        $mergedColors = array_merge(
            $activeTemplate['colors'] ?? [],
            $settings['colors'] ?? [],
        );
        $mergedTypography = array_merge(
            $activeTemplate['typography'] ?? [],
            $settings['typography'] ?? [],
        );
        $mergedSettings = $settings;
        $mergedSettings['colors'] = $mergedColors;
        $mergedSettings['typography'] = $mergedTypography;

        // Pre-build color fields array with resolved values for Fluid
        // (Fluid cannot resolve nested dynamic variables like {settings.colors.{color.key}})
        $colorLabels = [
            'primary' => 'Primärfarbe',
            'primaryLight' => 'Primär Hell',
            'primaryDark' => 'Primär Dunkel',
            'accent' => 'Akzentfarbe',
            'accentHover' => 'Akzent Hover',
            'bodyBackground' => 'Seiten-Hintergrund',
            'cardBackground' => 'Karten-Hintergrund',
            'footerBackground' => 'Footer-Hintergrund',
            'textBody' => 'Fließtext',
            'textHeading' => 'Überschriften',
            'textMuted' => 'Sekundärtext',
            'textNav' => 'Nav-Text',
            'textFooter' => 'Footer-Text',
            'textFooterHeading' => 'Footer-Titel',
        ];
        $colorFields = [];
        foreach ($colorLabels as $key => $label) {
            $colorFields[] = [
                'key' => $key,
                'label' => $label,
                'value' => $mergedColors[$key] ?? '',
            ];
        }

        GeneralUtility::makeInstance(PageRenderer::class)
            ->addJsFooterFile('EXT:ews_template_hub/Resources/Public/JavaScript/backend-module.js');

        $moduleTemplate = $this->moduleTemplateFactory->create($this->request);
        $moduleTemplate->assignMultiple([
            'template' => $activeTemplate,
            'settings' => $mergedSettings,
            'colorFields' => $colorFields,
        ]);

        return $moduleTemplate->renderResponse('Template/Settings');
    }

    public function saveSettingsAction(): ResponseInterface
    {
        $activeTemplate = $this->templateService->getActiveTemplate();
        if (!$activeTemplate) {
            return $this->redirect('list');
        }

        $formData = $this->request->getParsedBody()['tx_ewstemplatehub_ews_templatehub'] ?? [];

        $settings = [
            'colors' => [
                'primary' => $formData['primary'] ?? '',
                'primaryLight' => $formData['primaryLight'] ?? '',
                'primaryDark' => $formData['primaryDark'] ?? '',
                'accent' => $formData['accent'] ?? '',
                'accentHover' => $formData['accentHover'] ?? '',
                'bodyBackground' => $formData['bodyBackground'] ?? '',
                'cardBackground' => $formData['cardBackground'] ?? '',
                'footerBackground' => $formData['footerBackground'] ?? '',
                'textBody' => $formData['textBody'] ?? '',
                'textHeading' => $formData['textHeading'] ?? '',
                'textMuted' => $formData['textMuted'] ?? '',
                'textNav' => $formData['textNav'] ?? '',
                'textFooter' => $formData['textFooter'] ?? '',
                'textFooterHeading' => $formData['textFooterHeading'] ?? '',
            ],
            'typography' => [
                'fontFamily' => $formData['fontFamily'] ?? '',
                'headingFontFamily' => $formData['headingFontFamily'] ?? '',
                'baseFontSize' => $formData['baseFontSize'] ?? '',
                'lineHeight' => $formData['lineHeight'] ?? '',
            ],
            'layout' => [
                'navigationStyle' => $formData['navigationStyle'] ?? '',
                'footerLayout' => $formData['footerLayout'] ?? '',
                'containerMax' => $formData['containerMax'] ?? '',
                'sectionPadding' => $formData['sectionPadding'] ?? '',
                'borderRadius' => $formData['borderRadius'] ?? '',
                'borderRadiusLg' => $formData['borderRadiusLg'] ?? '',
            ],
            'logo' => [
                'logoMaxHeight' => $formData['logoMaxHeight'] ?? '',
                'navHeight' => $formData['navHeight'] ?? '',
            ],
        ];

        // Remove empty values
        foreach ($settings as $group => &$fields) {
            $fields = array_filter($fields, static fn($v) => $v !== '');
        }
        $settings = array_filter($settings);

        $success = $this->templateService->saveTemplateSettings($activeTemplate['key'], $settings);

        if ($success) {
            $this->flushCaches();
            $this->addFlashMessage(
                'Einstellungen für "' . $activeTemplate['name'] . '" wurden gespeichert.',
                'Einstellungen gespeichert',
                ContextualFeedbackSeverity::OK,
            );
        } else {
            $this->addFlashMessage(
                'Einstellungen konnten nicht gespeichert werden.',
                'Fehler',
                ContextualFeedbackSeverity::ERROR,
            );
        }

        return $this->redirect('settings');
    }

    public function resetSettingsAction(): ResponseInterface
    {
        $activeTemplate = $this->templateService->getActiveTemplate();
        if (!$activeTemplate) {
            return $this->redirect('list');
        }

        $this->templateService->saveTemplateSettings($activeTemplate['key'], []);
        $this->flushCaches();

        $this->addFlashMessage(
            'Einstellungen wurden auf Standard zurückgesetzt.',
            'Zurückgesetzt',
            ContextualFeedbackSeverity::OK,
        );

        return $this->redirect('settings');
    }

    private function flushCaches(): void
    {
        $cacheManager = GeneralUtility::makeInstance(CacheManager::class);
        $cacheManager->flushCachesInGroup('system');
        $cacheManager->flushCachesInGroup('pages');
    }
}
