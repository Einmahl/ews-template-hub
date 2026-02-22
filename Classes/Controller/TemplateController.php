<?php

declare(strict_types=1);

namespace Ews\EwsTemplateHub\Controller;

use Ews\EwsTemplateHub\Service\TemplateService;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Backend\Template\ModuleTemplateFactory;
use TYPO3\CMS\Core\Cache\CacheManager;
use TYPO3\CMS\Core\Type\ContextualFeedbackSeverity;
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

    private function flushCaches(): void
    {
        $cacheManager = GeneralUtility::makeInstance(CacheManager::class);
        $cacheManager->flushCachesInGroup('system');
        $cacheManager->flushCachesInGroup('pages');
    }
}
