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

namespace ITZBund\GsbPublicFrontend\Tests\Unit\Upgrades\Service;

use Doctrine\DBAL\Result;
use ITZBund\GsbPublicFrontend\Upgrades\Service\ConfigurationTemplateService;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\MockObject\MockObject;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\Expression\ExpressionBuilder;
use TYPO3\CMS\Core\Database\Query\QueryBuilder;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

class ConfigurationTemplateServiceTest extends UnitTestCase
{
    protected bool $resetSingletonInstances = true;
    protected ConfigurationTemplateService $fixture;
    protected ConnectionPool&MockObject $connectionPoolMock;
    protected QueryBuilder&MockObject $queryBuilderMock;
    protected ExpressionBuilder&MockObject $expressionBuilderMock;
    protected Result&MockObject $resultMock;

    protected function setUp(): void
    {
        parent::setUp();
        $this->connectionPoolMock = $this->createMock(ConnectionPool::class);
        $this->queryBuilderMock = $this->createMock(QueryBuilder::class);
        $this->expressionBuilderMock = $this->createMock(ExpressionBuilder::class);
        $this->resultMock = $this->createMock(Result::class);

        $this->fixture = new ConfigurationTemplateService($this->connectionPoolMock);
    }

    #[Test]
    #[TestDox('ConfigurationTemplateService class can be instantiated')]
    public function configurationTemplateServiceCanBeInstantiated(): void
    {
        self::assertInstanceOf(ConfigurationTemplateService::class, $this->fixture);
    }

    #[Test]
    #[TestDox('ConfigurationTemplateService class is not final')]
    public function configurationTemplateServiceIsNotFinal(): void
    {
        $reflection = new \ReflectionClass(ConfigurationTemplateService::class);
        self::assertFalse($reflection->isFinal());
    }

    #[Test]
    #[TestDox('ConfigurationTemplateService has correct namespace')]
    public function configurationTemplateServiceHasCorrectNamespace(): void
    {
        $reflection = new \ReflectionClass(ConfigurationTemplateService::class);
        self::assertEquals('ITZBund\\GsbPublicFrontend\\Upgrades\\Service', $reflection->getNamespaceName());
    }

    #[Test]
    #[TestDox('ConfigurationTemplateService has constructor')]
    public function configurationTemplateServiceHasConstructor(): void
    {
        $reflection = new \ReflectionClass(ConfigurationTemplateService::class);
        $constructor = $reflection->getConstructor();

        self::assertNotNull($constructor);
        self::assertCount(1, $constructor->getParameters());

        $parameter = $constructor->getParameters()[0];
        self::assertEquals('connectionPool', $parameter->getName());
        self::assertEquals(ConnectionPool::class, $parameter->getType()->getName());
    }

    #[Test]
    #[TestDox('ConfigurationTemplateService has correct constants')]
    public function configurationTemplateServiceHasCorrectConstants(): void
    {
        $reflection = new \ReflectionClass(ConfigurationTemplateService::class);

        self::assertTrue($reflection->hasConstant('GSB_FRONTEND_INCLUDE_STRING'));
        self::assertTrue($reflection->hasConstant('GSB_PUBLIC_FRONTEND_INCLUDE_STRING'));

        self::assertEquals('EXT:gsb_frontend/Configuration/TypoScript', $reflection->getConstant('GSB_FRONTEND_INCLUDE_STRING'));
        self::assertEquals('EXT:gsb_public_frontend/Configuration/TypoScript', $reflection->getConstant('GSB_PUBLIC_FRONTEND_INCLUDE_STRING'));
    }

    #[Test]
    #[TestDox('getTemplateRecordsWithoutInclude returns template records without include')]
    public function getTemplateRecordsWithoutIncludeReturnsTemplateRecordsWithoutInclude(): void
    {
        $expectedRecords = [
            ['uid' => 1, 'title' => 'Template 1'],
            ['uid' => 2, 'title' => 'Template 2'],
        ];

        $this->connectionPoolMock
            ->expects(self::once())
            ->method('getQueryBuilderForTable')
            ->with('sys_template')
            ->willReturn($this->queryBuilderMock);

        $this->queryBuilderMock
            ->expects(self::once())
            ->method('select')
            ->with('*')
            ->willReturnSelf();

        $this->queryBuilderMock
            ->expects(self::once())
            ->method('from')
            ->with('sys_template')
            ->willReturnSelf();

        $this->queryBuilderMock
            ->expects(self::exactly(2))
            ->method('expr')
            ->willReturn($this->expressionBuilderMock);

        $this->expressionBuilderMock
            ->expects(self::once())
            ->method('inSet')
            ->willReturn('inSet expression');

        $this->expressionBuilderMock
            ->expects(self::once())
            ->method('notInSet')
            ->willReturn('notInSet expression');

        $this->queryBuilderMock
            ->expects(self::once())
            ->method('where')
            ->willReturnSelf();

        $this->queryBuilderMock
            ->expects(self::exactly(2))
            ->method('createNamedParameter')
            ->willReturn('parameter');

        $this->queryBuilderMock
            ->expects(self::once())
            ->method('executeQuery')
            ->willReturn($this->resultMock);

        $this->resultMock
            ->expects(self::once())
            ->method('fetchAllAssociative')
            ->willReturn($expectedRecords);

        $result = $this->fixture->getTemplateRecordsWithoutInclude();
        self::assertEquals($expectedRecords, $result);
    }

    #[Test]
    #[TestDox('addMissingIncludeToTemplateRecords returns true when all records are updated successfully')]
    public function addMissingIncludeToTemplateRecordsReturnsTrueWhenAllRecordsAreUpdatedSuccessfully(): void
    {
        $templateRecords = [
            ['uid' => 1, 'include_static_file' => 'EXT:gsb_frontend/Configuration/TypoScript'],
            ['uid' => 2, 'include_static_file' => 'EXT:gsb_frontend/Configuration/TypoScript'],
        ];

        // Mock getTemplateRecordsWithoutInclude
        $this->connectionPoolMock
            ->expects(self::exactly(3))
            ->method('getQueryBuilderForTable')
            ->with('sys_template')
            ->willReturn($this->queryBuilderMock);

        $this->queryBuilderMock
            ->expects(self::once())
            ->method('select')
            ->with('*')
            ->willReturnSelf();

        $this->queryBuilderMock
            ->expects(self::once())
            ->method('from')
            ->with('sys_template')
            ->willReturnSelf();

        $this->queryBuilderMock
            ->expects(self::exactly(6))
            ->method('expr')
            ->willReturn($this->expressionBuilderMock);

        $this->expressionBuilderMock
            ->expects(self::once())
            ->method('inSet')
            ->willReturn('inSet expression');

        $this->expressionBuilderMock
            ->expects(self::exactly(3))
            ->method('notInSet')
            ->willReturn('notInSet expression');

        $this->expressionBuilderMock
            ->expects(self::exactly(2))
            ->method('eq')
            ->willReturn('eq expression');

        $this->queryBuilderMock
            ->expects(self::exactly(3))
            ->method('where')
            ->willReturnSelf();

        $this->queryBuilderMock
            ->expects(self::exactly(4))
            ->method('createNamedParameter')
            ->willReturn('parameter');

        $this->queryBuilderMock
            ->expects(self::once())
            ->method('executeQuery')
            ->willReturn($this->resultMock);

        $this->resultMock
            ->expects(self::once())
            ->method('fetchAllAssociative')
            ->willReturn($templateRecords);

        // Mock addIncludeToTemplateRecord calls
        $this->queryBuilderMock
            ->expects(self::exactly(2))
            ->method('update')
            ->with('sys_template')
            ->willReturnSelf();

        $this->queryBuilderMock
            ->expects(self::exactly(2))
            ->method('set')
            ->willReturnSelf();

        $this->queryBuilderMock
            ->expects(self::exactly(2))
            ->method('executeStatement')
            ->willReturn(1);

        $result = $this->fixture->addMissingIncludeToTemplateRecords();
        self::assertTrue($result);
    }

    #[Test]
    #[TestDox('addMissingIncludeToTemplateRecords returns false when not all records are updated successfully')]
    public function addMissingIncludeToTemplateRecordsReturnsFalseWhenNotAllRecordsAreUpdatedSuccessfully(): void
    {
        $templateRecords = [
            ['uid' => 1, 'include_static_file' => 'EXT:gsb_frontend/Configuration/TypoScript'],
            ['uid' => 2, 'include_static_file' => 'EXT:gsb_frontend/Configuration/TypoScript'],
        ];

        // Mock getTemplateRecordsWithoutInclude
        $this->connectionPoolMock
            ->expects(self::exactly(3))
            ->method('getQueryBuilderForTable')
            ->with('sys_template')
            ->willReturn($this->queryBuilderMock);

        $this->queryBuilderMock
            ->expects(self::once())
            ->method('select')
            ->with('*')
            ->willReturnSelf();

        $this->queryBuilderMock
            ->expects(self::once())
            ->method('from')
            ->with('sys_template')
            ->willReturnSelf();

        $this->queryBuilderMock
            ->expects(self::exactly(6))
            ->method('expr')
            ->willReturn($this->expressionBuilderMock);

        $this->expressionBuilderMock
            ->expects(self::once())
            ->method('inSet')
            ->willReturn('inSet expression');

        $this->expressionBuilderMock
            ->expects(self::exactly(3))
            ->method('notInSet')
            ->willReturn('notInSet expression');

        $this->expressionBuilderMock
            ->expects(self::exactly(2))
            ->method('eq')
            ->willReturn('eq expression');

        $this->queryBuilderMock
            ->expects(self::exactly(3))
            ->method('where')
            ->willReturnSelf();

        $this->queryBuilderMock
            ->expects(self::exactly(4))
            ->method('createNamedParameter')
            ->willReturn('parameter');

        $this->queryBuilderMock
            ->expects(self::once())
            ->method('executeQuery')
            ->willReturn($this->resultMock);

        $this->resultMock
            ->expects(self::once())
            ->method('fetchAllAssociative')
            ->willReturn($templateRecords);

        // Mock addIncludeToTemplateRecord calls
        $this->queryBuilderMock
            ->expects(self::exactly(2))
            ->method('update')
            ->with('sys_template')
            ->willReturnSelf();

        $this->queryBuilderMock
            ->expects(self::exactly(2))
            ->method('set')
            ->willReturnSelf();

        $this->queryBuilderMock
            ->expects(self::exactly(2))
            ->method('executeStatement')
            ->willReturnOnConsecutiveCalls(1, 0);

        $result = $this->fixture->addMissingIncludeToTemplateRecords();
        self::assertFalse($result);
    }

    #[Test]
    #[TestDox('addMissingStaticTemplate adds include string at correct position')]
    public function addMissingStaticTemplateAddsIncludeStringAtCorrectPosition(): void
    {
        $includeStaticFile = 'EXT:other/Configuration/TypoScript,EXT:gsb_frontend/Configuration/TypoScript,EXT:another/Configuration/TypoScript';

        $reflection = new \ReflectionClass(ConfigurationTemplateService::class);
        $method = $reflection->getMethod('addMissingStaticTemplate');
        $method->setAccessible(true);

        $result = $method->invoke($this->fixture, $includeStaticFile);

        $expected = 'EXT:other/Configuration/TypoScript,EXT:gsb_public_frontend/Configuration/TypoScript,EXT:gsb_frontend/Configuration/TypoScript,EXT:another/Configuration/TypoScript';
        self::assertEquals($expected, $result);
    }

    #[Test]
    #[TestDox('addMissingStaticTemplate returns original string when gsb_frontend include not found')]
    public function addMissingStaticTemplateReturnsOriginalStringWhenGsbFrontendIncludeNotFound(): void
    {
        $includeStaticFile = 'EXT:other/Configuration/TypoScript,EXT:another/Configuration/TypoScript';

        $reflection = new \ReflectionClass(ConfigurationTemplateService::class);
        $method = $reflection->getMethod('addMissingStaticTemplate');
        $method->setAccessible(true);

        $result = $method->invoke($this->fixture, $includeStaticFile);

        self::assertEquals($includeStaticFile, $result);
    }

    #[Test]
    #[TestDox('addMissingStaticTemplate handles empty string')]
    public function addMissingStaticTemplateHandlesEmptyString(): void
    {
        $includeStaticFile = '';

        $reflection = new \ReflectionClass(ConfigurationTemplateService::class);
        $method = $reflection->getMethod('addMissingStaticTemplate');
        $method->setAccessible(true);

        $result = $method->invoke($this->fixture, $includeStaticFile);

        self::assertEquals($includeStaticFile, $result);
    }

    #[Test]
    #[TestDox('addMissingStaticTemplate handles single gsb_frontend include')]
    public function addMissingStaticTemplateHandlesSingleGsbFrontendInclude(): void
    {
        $includeStaticFile = 'EXT:gsb_frontend/Configuration/TypoScript';

        $reflection = new \ReflectionClass(ConfigurationTemplateService::class);
        $method = $reflection->getMethod('addMissingStaticTemplate');
        $method->setAccessible(true);

        $result = $method->invoke($this->fixture, $includeStaticFile);

        $expected = 'EXT:gsb_public_frontend/Configuration/TypoScript,EXT:gsb_frontend/Configuration/TypoScript';
        self::assertEquals($expected, $result);
    }

    #[Test]
    #[TestDox('ConfigurationTemplateService has all required methods')]
    public function configurationTemplateServiceHasAllRequiredMethods(): void
    {
        $reflection = new \ReflectionClass(ConfigurationTemplateService::class);

        self::assertTrue($reflection->hasMethod('addMissingIncludeToTemplateRecords'));
        self::assertTrue($reflection->hasMethod('getTemplateRecordsWithoutInclude'));
        self::assertTrue($reflection->hasMethod('addIncludeToTemplateRecord'));
        self::assertTrue($reflection->hasMethod('addMissingStaticTemplate'));

        $addMissingIncludeMethod = $reflection->getMethod('addMissingIncludeToTemplateRecords');
        self::assertTrue($addMissingIncludeMethod->isPublic());
        self::assertEquals('bool', $addMissingIncludeMethod->getReturnType()->getName());

        $getTemplateRecordsMethod = $reflection->getMethod('getTemplateRecordsWithoutInclude');
        self::assertTrue($getTemplateRecordsMethod->isPublic());
        self::assertEquals('array', $getTemplateRecordsMethod->getReturnType()->getName());

        $addIncludeMethod = $reflection->getMethod('addIncludeToTemplateRecord');
        self::assertTrue($addIncludeMethod->isProtected());
        self::assertEquals('bool', $addIncludeMethod->getReturnType()->getName());

        $addMissingStaticMethod = $reflection->getMethod('addMissingStaticTemplate');
        self::assertTrue($addMissingStaticMethod->isProtected());
        self::assertEquals('string', $addMissingStaticMethod->getReturnType()->getName());
    }

    #[Test]
    #[TestDox('addIncludeToTemplateRecord returns true when record is updated successfully')]
    public function addIncludeToTemplateRecordReturnsTrueWhenRecordIsUpdatedSuccessfully(): void
    {
        $templateRecord = ['uid' => 1, 'include_static_file' => 'EXT:gsb_frontend/Configuration/TypoScript'];

        $this->connectionPoolMock
            ->expects(self::once())
            ->method('getQueryBuilderForTable')
            ->with('sys_template')
            ->willReturn($this->queryBuilderMock);

        $this->queryBuilderMock
            ->expects(self::once())
            ->method('update')
            ->with('sys_template')
            ->willReturnSelf();

        $this->queryBuilderMock
            ->expects(self::exactly(2))
            ->method('expr')
            ->willReturn($this->expressionBuilderMock);

        $this->expressionBuilderMock
            ->expects(self::once())
            ->method('eq')
            ->willReturn('eq expression');

        $this->expressionBuilderMock
            ->expects(self::once())
            ->method('notInSet')
            ->willReturn('notInSet expression');

        $this->queryBuilderMock
            ->expects(self::once())
            ->method('where')
            ->willReturnSelf();

        $this->queryBuilderMock
            ->expects(self::once())
            ->method('set')
            ->willReturnSelf();

        $this->queryBuilderMock
            ->expects(self::once())
            ->method('createNamedParameter')
            ->willReturn('parameter');

        $this->queryBuilderMock
            ->expects(self::once())
            ->method('executeStatement')
            ->willReturn(1);

        $reflection = new \ReflectionClass(ConfigurationTemplateService::class);
        $method = $reflection->getMethod('addIncludeToTemplateRecord');
        $method->setAccessible(true);

        $result = $method->invoke($this->fixture, $templateRecord);
        self::assertTrue($result);
    }

    #[Test]
    #[TestDox('addIncludeToTemplateRecord returns false when record is not updated')]
    public function addIncludeToTemplateRecordReturnsFalseWhenRecordIsNotUpdated(): void
    {
        $templateRecord = ['uid' => 1, 'include_static_file' => 'EXT:gsb_frontend/Configuration/TypoScript'];

        $this->connectionPoolMock
            ->expects(self::once())
            ->method('getQueryBuilderForTable')
            ->with('sys_template')
            ->willReturn($this->queryBuilderMock);

        $this->queryBuilderMock
            ->expects(self::once())
            ->method('update')
            ->with('sys_template')
            ->willReturnSelf();

        $this->queryBuilderMock
            ->expects(self::exactly(2))
            ->method('expr')
            ->willReturn($this->expressionBuilderMock);

        $this->expressionBuilderMock
            ->expects(self::once())
            ->method('eq')
            ->willReturn('eq expression');

        $this->expressionBuilderMock
            ->expects(self::once())
            ->method('notInSet')
            ->willReturn('notInSet expression');

        $this->queryBuilderMock
            ->expects(self::once())
            ->method('where')
            ->willReturnSelf();

        $this->queryBuilderMock
            ->expects(self::once())
            ->method('set')
            ->willReturnSelf();

        $this->queryBuilderMock
            ->expects(self::once())
            ->method('createNamedParameter')
            ->willReturn('parameter');

        $this->queryBuilderMock
            ->expects(self::once())
            ->method('executeStatement')
            ->willReturn(0);

        $reflection = new \ReflectionClass(ConfigurationTemplateService::class);
        $method = $reflection->getMethod('addIncludeToTemplateRecord');
        $method->setAccessible(true);

        $result = $method->invoke($this->fixture, $templateRecord);
        self::assertFalse($result);
    }
}
