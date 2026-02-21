<?php

declare(strict_types=1);

namespace Ews\EwsTemplateHub\Controller;

use Ews\EwsTemplateHub\Service\TemplateService;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Backend\Template\ModuleTemplateFactory;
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
        $this->templateService->activateTemplate($templateKey);

        return $this->redirect('list');
    }
}
