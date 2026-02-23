<?php

use Ews\EwsTemplateHub\Controller\TemplateController;

return [
    'ews_templatehub' => [
        'parent' => 'tools',
        'position' => ['after' => 'tools_ExtensionmanagerExtensionmanager'],
        'access' => 'admin',
        'iconIdentifier' => 'ews-template-hub-icon',
        'labels' => 'LLL:EXT:ews_template_hub/Resources/Private/Language/locallang_mod.xlf',
        'extensionName' => 'EwsTemplateHub',
        'controllerActions' => [
            TemplateController::class => ['list', 'activate', 'upload', 'delete', 'settings', 'saveSettings', 'resetSettings'],
        ],
    ],
];
