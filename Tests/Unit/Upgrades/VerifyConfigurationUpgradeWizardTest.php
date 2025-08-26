<?php

// SPDX-FileCopyrightText: 2025 Bundesrepublik Deutschland, vertreten durch das BMI/ITZBund
//
// SPDX-License-Identifier: GPL-3.0-or-later

declare(strict_types=1);

/*
  * This file is part of the package itzbund/gsb-public-frontend of the GSB 11 Project by ITZBund.
  *
  * Copyright (C) 2025 Bundesrepublik Deutschland, vertreten durch das
  * BMI/ITZBund. Author: Christian Rath-Ulrich
  *
  * It is free software; you can redistribute it and/or modify it under
  * the terms of the GNU General Public License, either version 3
  * of the License, or any later version.
  *
  * For the full copyright and license information, please read the
  * LICENSE file that was distributed with this source code.
  */

namespace ITZBund\GsbPublicFrontend\Tests\Unit\Upgrades;

use ITZBund\GsbPublicFrontend\Upgrades\Service\ConfigurationTemplateService;
use ITZBund\GsbPublicFrontend\Upgrades\VerifyConfigurationUpgradeWizard;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\MockObject\MockObject;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

class VerifyConfigurationUpgradeWizardTest extends UnitTestCase
{
    protected bool $resetSingletonInstances = true;
    protected VerifyConfigurationUpgradeWizard $fixture;
    protected ConfigurationTemplateService&MockObject $templateServiceMock;

    protected function setUp(): void
    {
        parent::setUp();
        $this->templateServiceMock = $this->createMock(ConfigurationTemplateService::class);
        $this->fixture = new VerifyConfigurationUpgradeWizard($this->templateServiceMock);
    }

    #[Test]
    #[TestDox('VerifyConfigurationUpgradeWizard class can be instantiated')]
    public function verifyConfigurationUpgradeWizardCanBeInstantiated(): void
    {
        self::assertInstanceOf(VerifyConfigurationUpgradeWizard::class, $this->fixture);
    }

    #[Test]
    #[TestDox('VerifyConfigurationUpgradeWizard class is not final')]
    public function verifyConfigurationUpgradeWizardIsNotFinal(): void
    {
        $reflection = new \ReflectionClass(VerifyConfigurationUpgradeWizard::class);
        self::assertFalse($reflection->isFinal());
    }

    #[Test]
    #[TestDox('VerifyConfigurationUpgradeWizard has correct namespace')]
    public function verifyConfigurationUpgradeWizardHasCorrectNamespace(): void
    {
        $reflection = new \ReflectionClass(VerifyConfigurationUpgradeWizard::class);
        self::assertEquals('ITZBund\\GsbPublicFrontend\\Upgrades', $reflection->getNamespaceName());
    }

    #[Test]
    #[TestDox('VerifyConfigurationUpgradeWizard implements required interfaces')]
    public function verifyConfigurationUpgradeWizardImplementsRequiredInterfaces(): void
    {
        $reflection = new \ReflectionClass(VerifyConfigurationUpgradeWizard::class);
        $interfaces = $reflection->getInterfaceNames();
        
        self::assertContains('TYPO3\\CMS\\Install\\Updates\\UpgradeWizardInterface', $interfaces);
        self::assertContains('TYPO3\\CMS\\Install\\Updates\\RepeatableInterface', $interfaces);
    }

    #[Test]
    #[TestDox('VerifyConfigurationUpgradeWizard has constructor')]
    public function verifyConfigurationUpgradeWizardHasConstructor(): void
    {
        $reflection = new \ReflectionClass(VerifyConfigurationUpgradeWizard::class);
        $constructor = $reflection->getConstructor();

        self::assertNotNull($constructor);
        self::assertCount(1, $constructor->getParameters());

        $parameter = $constructor->getParameters()[0];
        self::assertEquals('templateService', $parameter->getName());
        self::assertEquals(ConfigurationTemplateService::class, $parameter->getType()->getName());
    }

    #[Test]
    #[TestDox('getTitle method returns correct title')]
    public function getTitleMethodReturnsCorrectTitle(): void
    {
        $title = $this->fixture->getTitle();
        self::assertEquals('GSB Public Frontend Configuration Upgrade Wizard', $title);
    }

    #[Test]
    #[TestDox('getDescription method returns correct description')]
    public function getDescriptionMethodReturnsCorrectDescription(): void
    {
        $description = $this->fixture->getDescription();
        self::assertEquals('This wizard ensures that the gsb_frontend typoscript includes are migrated', $description);
    }

    #[Test]
    #[TestDox('getPrerequisites method returns empty array')]
    public function getPrerequisitesMethodReturnsEmptyArray(): void
    {
        $prerequisites = $this->fixture->getPrerequisites();
        self::assertIsArray($prerequisites);
        self::assertEmpty($prerequisites);
    }

    #[Test]
    #[TestDox('updateNecessary returns true when template service finds missing includes')]
    public function updateNecessaryReturnsTrueWhenTemplateServiceFindsMissingIncludes(): void
    {
        $this->templateServiceMock
            ->expects(self::once())
            ->method('getTemplateRecordsWithoutInclude')
            ->willReturn([['uid' => 1], ['uid' => 2]]);

        $result = $this->fixture->updateNecessary();
        self::assertTrue($result);
    }

    #[Test]
    #[TestDox('updateNecessary returns false when template service finds no missing includes')]
    public function updateNecessaryReturnsFalseWhenTemplateServiceFindsNoMissingIncludes(): void
    {
        $this->templateServiceMock
            ->expects(self::once())
            ->method('getTemplateRecordsWithoutInclude')
            ->willReturn([]);

        $result = $this->fixture->updateNecessary();
        self::assertFalse($result);
    }

    #[Test]
    #[TestDox('executeUpdate calls template service and returns true when successful')]
    public function executeUpdateCallsTemplateServiceAndReturnsTrueWhenSuccessful(): void
    {
        $this->templateServiceMock
            ->expects(self::once())
            ->method('addMissingIncludeToTemplateRecords')
            ->willReturn(true);

        $result = $this->fixture->executeUpdate();
        self::assertTrue($result);
    }

    #[Test]
    #[TestDox('executeUpdate calls template service and returns false when unsuccessful')]
    public function executeUpdateCallsTemplateServiceAndReturnsFalseWhenUnsuccessful(): void
    {
        $this->templateServiceMock
            ->expects(self::once())
            ->method('addMissingIncludeToTemplateRecords')
            ->willReturn(false);

        $result = $this->fixture->executeUpdate();
        self::assertFalse($result);
    }

    #[Test]
    #[TestDox('VerifyConfigurationUpgradeWizard has UpgradeWizard attribute')]
    public function verifyConfigurationUpgradeWizardHasUpgradeWizardAttribute(): void
    {
        $reflection = new \ReflectionClass(VerifyConfigurationUpgradeWizard::class);
        $attributes = $reflection->getAttributes();
        
        $hasUpgradeWizardAttribute = false;
        foreach ($attributes as $attribute) {
            if ($attribute->getName() === 'TYPO3\\CMS\\Install\\Attribute\\UpgradeWizard') {
                $hasUpgradeWizardAttribute = true;
                $arguments = $attribute->getArguments();
                self::assertEquals('gsbpublicfrontend_verifyConfigurationWizard', $arguments[0]);
                break;
            }
        }
        
        self::assertTrue($hasUpgradeWizardAttribute, 'UpgradeWizard attribute not found');
    }

    #[Test]
    #[TestDox('VerifyConfigurationUpgradeWizard has all required methods')]
    public function verifyConfigurationUpgradeWizardHasAllRequiredMethods(): void
    {
        $reflection = new \ReflectionClass(VerifyConfigurationUpgradeWizard::class);

        self::assertTrue($reflection->hasMethod('getTitle'));
        self::assertTrue($reflection->hasMethod('getDescription'));
        self::assertTrue($reflection->hasMethod('executeUpdate'));
        self::assertTrue($reflection->hasMethod('updateNecessary'));
        self::assertTrue($reflection->hasMethod('getPrerequisites'));

        $getTitleMethod = $reflection->getMethod('getTitle');
        self::assertTrue($getTitleMethod->isPublic());
        self::assertEquals('string', $getTitleMethod->getReturnType()->getName());

        $getDescriptionMethod = $reflection->getMethod('getDescription');
        self::assertTrue($getDescriptionMethod->isPublic());
        self::assertEquals('string', $getDescriptionMethod->getReturnType()->getName());

        $executeUpdateMethod = $reflection->getMethod('executeUpdate');
        self::assertTrue($executeUpdateMethod->isPublic());
        self::assertEquals('bool', $executeUpdateMethod->getReturnType()->getName());

        $updateNecessaryMethod = $reflection->getMethod('updateNecessary');
        self::assertTrue($updateNecessaryMethod->isPublic());
        self::assertEquals('bool', $updateNecessaryMethod->getReturnType()->getName());

        $getPrerequisitesMethod = $reflection->getMethod('getPrerequisites');
        self::assertTrue($getPrerequisitesMethod->isPublic());
        self::assertEquals('array', $getPrerequisitesMethod->getReturnType()->getName());
    }
}
