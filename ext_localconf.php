<?php

/*
 * Copyright notice
 *
 * (c) DMK E-BUSINESS GmbH <dev@dmk-ebusiness.de>
 * All rights reserved
 *
 * This file is part of the "mkvarnish" Extension for TYPO3 CMS.
 *
 * This script is part of the TYPO3 project. The TYPO3 project is
 * free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 *
 * GNU Lesser General Public License can be found at
 * www.gnu.org/licenses/lgpl.html
 *
 * This script is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * This copyright notice MUST APPEAR in all copies of the script!
 */

if (!defined('TYPO3')) {
    exit('Access denied.');
}

call_user_func(
    function (): void {
        $configurationUtility = new DMK\Mkvarnish\Utility\Configuration();
        $typoScriptSetup = '';
        if ($configurationUtility->isSendCacheHeadersEnabled()) {
            $typoScriptSetup .= 'config.sendCacheHeaders = 1';
        }

        TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTypoScript(
            'varnish',
            'setup',
            $typoScriptSetup,
            43
        );

        if ($configurationUtility->isSendCacheHeadersEnabled()) {
            $GLOBALS['TYPO3_CONF_VARS']['SYS']['caching']['cacheConfigurations']['varnish'] = [
                'backend' => DMK\Mkvarnish\Cache\VarnishBackend::class,
                'frontend' => TYPO3\CMS\Core\Cache\Frontend\VariableFrontend::class,
                'groups' => ['pages', 'all'],
            ];
        }
    }
);
