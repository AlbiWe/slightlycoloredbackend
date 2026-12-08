<?php

declare(strict_types=1);

namespace Awit\SlightlyColoredBackend\EventListener;

use TYPO3\CMS\Backend\Controller\Event\BeforeBackendPageRenderEvent;
use TYPO3\CMS\Core\Attribute\AsEventListener;

final readonly class LoadUserColorStyle
{
    #[AsEventListener(event: BeforeBackendPageRenderEvent::class)]
    public function __invoke(BeforeBackendPageRenderEvent $event): void
    {
        $settings = $GLOBALS['BE_USER']->getUserSettings();
        $userStyle = $settings->has('slightlyColoredBackendStyle')
            ? $settings->get('slightlyColoredBackendStyle')
            : 'inherit';
        $defaultStyle = $GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['slightlycoloredbackend']['defaultColorStyle'] ?? 'standard';
        $style = $userStyle === 'inherit' ? $defaultStyle : $userStyle;

        if (!in_array($style, ['light', 'colored'], true)) {
            return;
        }

        $css = 'PKG:awit/slightlycoloredbackend:Resources/Public/Css/';
        $event->pageRenderer->addCssFile($css . 'loading-progress.css');
        $event->pageRenderer->addCssFile($css . 'module-colors.css');

        if ($style === 'colored') {
            $event->pageRenderer->addCssFile($css . 'not-so-light.css');
        }
    }
}
