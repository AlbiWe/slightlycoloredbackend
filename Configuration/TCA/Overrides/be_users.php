<?php

defined('TYPO3') or die('Access denied.');

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addUserSetting(
    'slightlyColoredBackendStyle',
    [
        'label' => 'LLL:EXT:slightlycoloredbackend/Resources/Private/Language/locallang.xlf:colorStyle',
        'config' => [
            'type' => 'select',
            'renderType' => 'selectSingle',
            'default' => 'inherit',
            'items' => [
                ['label' => 'LLL:EXT:slightlycoloredbackend/Resources/Private/Language/locallang.xlf:useGlobalDefault', 'value' => 'inherit'],
                ['label' => 'LLL:EXT:slightlycoloredbackend/Resources/Private/Language/locallang.xlf:standard', 'value' => 'standard'],
                ['label' => 'LLL:EXT:slightlycoloredbackend/Resources/Private/Language/locallang.xlf:lightColored', 'value' => 'light'],
                ['label' => 'LLL:EXT:slightlycoloredbackend/Resources/Private/Language/locallang.xlf:colored', 'value' => 'colored'],
            ],
        ],
    ],
    'after:theme'
);
