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

namespace ITZBund\GsbPublicFrontend\Upgrades;

use ITZBund\GsbPublicFrontend\Upgrades\Service\ConfigurationTemplateService;
use TYPO3\CMS\Install\Attribute\UpgradeWizard;
use TYPO3\CMS\Install\Updates\RepeatableInterface;
use TYPO3\CMS\Install\Updates\UpgradeWizardInterface;

#[UpgradeWizard('gsbpublicfrontend_verifyConfigurationWizard')]
class VerifyConfigurationUpgradeWizard implements UpgradeWizardInterface, RepeatableInterface
{
    public function __construct(
        private readonly ConfigurationTemplateService $templateService
    ) {}

    public function getTitle(): string
    {
        return 'GSB Public Frontend Configuration Upgrade Wizard';
    }

    public function getDescription(): string
    {
        return 'This wizard ensures that the gsb_frontend typoscript includes are migrated';
    }

    public function executeUpdate(): bool
    {
        return $this->templateService->addMissingIncludeToTemplateRecords();
    }

    public function updateNecessary(): bool
    {
        $missingIncludes = $this->templateService->getTemplateRecordsWithoutInclude();
        return count($missingIncludes) > 0;
    }

    public function getPrerequisites(): array
    {
        return [];
    }
}
