<?php

// SPDX-FileCopyrightText: 2025 Bundesrepublik Deutschland, vertreten durch das BMI/ITZBund
//
// SPDX-License-Identifier: GPL-3.0-or-later

declare(strict_types=1);

/*
 * This file is part of the package itzbund/gsb-solr of the GSB 11 Project by ITZBund.
 *
 * Copyright (C) 2025 Bundesrepublik Deutschland, vertreten durch das
 * BMI/ITZBund. Author: Patrick Schriner
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 3
 * of the License, or any later version.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * The TYPO3 project - inspiring people to share!
 */

namespace ITZBund\GsbPublicFrontend\Upgrades\Service;

use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class ConfigurationTemplateService
{
    private const GSB_FRONTEND_INCLUDE_STRING = 'EXT:gsb_frontend/Configuration/TypoScript';

    private const GSB_PUBLIC_FRONTEND_INCLUDE_STRING = 'EXT:gsb_public_frontend/Configuration/TypoScript';

    public function __construct(
        private readonly ConnectionPool $connectionPool
    ) {}

    public function addMissingIncludeToTemplateRecords(): bool
    {
        $affectedRecords = $this->getTemplateRecordsWithoutInclude();
        $templatesAdded = 0;

        foreach ($affectedRecords as $templateRecord) {
            if ($this->addIncludeToTemplateRecord($templateRecord)) {
                ++$templatesAdded;
            }
        }

        return count($affectedRecords) === $templatesAdded;
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    public function getTemplateRecordsWithoutInclude(): array
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('sys_template');

        return $queryBuilder
            ->select('*')
            ->from('sys_template')
            ->where(
                $queryBuilder->expr()->inSet(
                    'include_static_file',
                    $queryBuilder->createNamedParameter(self::GSB_FRONTEND_INCLUDE_STRING)
                ),
                $queryBuilder->expr()->notInSet(
                    'include_static_file',
                    $queryBuilder->createNamedParameter(self::GSB_PUBLIC_FRONTEND_INCLUDE_STRING)
                )
            )
            ->executeQuery()
            ->fetchAllAssociative();
    }

    /**
     * @param array<string,mixed> $templateRecord
     */
    protected function addIncludeToTemplateRecord(array $templateRecord): bool
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('sys_template');

        $affectedRows = $queryBuilder->update('sys_template')
            ->where(
                $queryBuilder->expr()->eq('uid', $templateRecord['uid']),
                $queryBuilder->expr()->notInSet(
                    'include_static_file',
                    $queryBuilder->createNamedParameter(self::GSB_PUBLIC_FRONTEND_INCLUDE_STRING)
                )
            )
            ->set(
                'include_static_file',
                $this->addMissingStaticTemplate($templateRecord['include_static_file'])
            )
            ->executeStatement();

        return $affectedRows > 0;
    }

    protected function addMissingStaticTemplate(string $includeStaticFile): string
    {
        $staticIncludes = GeneralUtility::trimExplode(',', $includeStaticFile);
        $position = array_search(self::GSB_FRONTEND_INCLUDE_STRING, $staticIncludes, true);
        if ($position === false) {
            return $includeStaticFile;
        }
        $newStaticIncludes = array_merge(
            array_slice($staticIncludes, 0, $position),
            [self::GSB_PUBLIC_FRONTEND_INCLUDE_STRING],
            array_slice($staticIncludes, $position),
        );
        return implode(',', $newStaticIncludes);
    }
}
