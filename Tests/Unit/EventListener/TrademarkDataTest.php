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

namespace ITZBund\GsbPublicFrontend\Tests\Unit\EventListener;

use ITZBund\GsbCore\Event\GetTrademarkLogoEvent;
use ITZBund\GsbCore\Event\GetTrademarkTextEvent;
use ITZBund\GsbPublicFrontend\EventListener\TrademarkData;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

class TrademarkDataTest extends UnitTestCase
{
    protected bool $resetSingletonInstances = true;
    protected TrademarkData $fixture;

    protected function setUp(): void
    {
        parent::setUp();
        $this->fixture = new TrademarkData();
    }

    #[Test]
    #[TestDox('TrademarkData class can be instantiated')]
    public function trademarkDataCanBeInstantiated(): void
    {
        self::assertInstanceOf(TrademarkData::class, $this->fixture);
    }

    #[Test]
    #[TestDox('TrademarkData class is final')]
    public function trademarkDataIsFinal(): void
    {
        $reflection = new \ReflectionClass(TrademarkData::class);
        self::assertTrue($reflection->isFinal());
    }

    #[Test]
    #[TestDox('TrademarkData has correct namespace')]
    public function trademarkDataHasCorrectNamespace(): void
    {
        $reflection = new \ReflectionClass(TrademarkData::class);
        self::assertEquals('ITZBund\\GsbPublicFrontend\\EventListener', $reflection->getNamespaceName());
    }

    #[Test]
    #[TestDox('TrademarkData has getLogo method')]
    public function trademarkDataHasGetLogoMethod(): void
    {
        $reflection = new \ReflectionClass(TrademarkData::class);

        self::assertTrue($reflection->hasMethod('getLogo'));

        $method = $reflection->getMethod('getLogo');
        self::assertTrue($method->isPublic());
        self::assertEquals('void', $method->getReturnType()->getName());
        self::assertCount(1, $method->getParameters());

        $parameter = $method->getParameters()[0];
        self::assertEquals('event', $parameter->getName());
        self::assertEquals(GetTrademarkLogoEvent::class, $parameter->getType()->getName());
    }

    #[Test]
    #[TestDox('TrademarkData has getText method')]
    public function trademarkDataHasGetTextMethod(): void
    {
        $reflection = new \ReflectionClass(TrademarkData::class);

        self::assertTrue($reflection->hasMethod('getText'));

        $method = $reflection->getMethod('getText');
        self::assertTrue($method->isPublic());
        self::assertEquals('void', $method->getReturnType()->getName());
        self::assertCount(1, $method->getParameters());

        $parameter = $method->getParameters()[0];
        self::assertEquals('event', $parameter->getName());
        self::assertEquals(GetTrademarkTextEvent::class, $parameter->getType()->getName());
    }

    #[Test]
    #[TestDox('TrademarkData has constructor')]
    public function trademarkDataHasConstructor(): void
    {
        $reflection = new \ReflectionClass(TrademarkData::class);
        $constructor = $reflection->getConstructor();

        self::assertNotNull($constructor);
        self::assertCount(0, $constructor->getParameters());
    }

    #[Test]
    #[TestDox('getLogo method sets SVG content in GetTrademarkLogoEvent')]
    public function getLogoMethodSetsSvgContentInGetTrademarkLogoEvent(): void
    {
        $event = new GetTrademarkLogoEvent();

        $this->fixture->getLogo($event);

        $value = $event->getValue();
        self::assertNotEmpty($value);
        self::assertStringContainsString('<svg', $value);
        self::assertStringContainsString('data-name="eagle"', $value);
        self::assertStringContainsString('id="eagle"', $value);
        self::assertStringContainsString('viewBox="0 15 60 30"', $value);
        self::assertStringContainsString('width="23.35"', $value);
        self::assertStringContainsString('height="21.78"', $value);
        self::assertStringContainsString('xmlns="http://www.w3.org/2000/svg"', $value);
        self::assertStringContainsString('aria-hidden="true"', $value);
        self::assertStringContainsString('fill="currentColor"', $value);
        self::assertStringContainsString('<g clip-path="url(#clip0_3067_15379)">', $value);
        self::assertStringContainsString('<path fill-rule="evenodd" clip-rule="evenodd"', $value);
        self::assertStringContainsString('id="flag"', $value);
        self::assertStringContainsString('viewBox="0 0 5.5 92"', $value);
        self::assertStringContainsString('width="5.5"', $value);
        self::assertStringContainsString('height="92"', $value);
        self::assertStringContainsString('<g data-name="bpa-flag">', $value);
        self::assertStringContainsString('fill="black"', $value);
    }

    #[Test]
    #[TestDox('getText method sets SVG content in GetTrademarkTextEvent')]
    public function getTextMethodSetsSvgContentInGetTrademarkTextEvent(): void
    {
        $event = new GetTrademarkTextEvent();

        $this->fixture->getText($event);

        $value = $event->getValue();
        self::assertNotEmpty($value);
        self::assertStringContainsString('<svg', $value);
        self::assertStringContainsString('xmlns="http://www.w3.org/2000/svg"', $value);
        self::assertStringContainsString('id="text"', $value);
        self::assertStringContainsString('height="60"', $value);
        self::assertStringContainsString('width="105"', $value);
        self::assertStringContainsString('viewBox="0 0 105 32"', $value);
        self::assertStringContainsString('aria-hidden="true"', $value);
        self::assertStringContainsString('fill="currentColor"', $value);
        self::assertStringContainsString('<text x="50%" y="12"', $value);
        self::assertStringContainsString('text-anchor="middle"', $value);
        self::assertStringContainsString('font-size="24"', $value);
        self::assertStringContainsString('font-family="Arial, sans-serif"', $value);
        self::assertStringContainsString('GSB', $value);
    }

    #[Test]
    #[TestDox('getLogo method overwrites existing value in GetTrademarkLogoEvent')]
    public function getLogoMethodOverwritesExistingValueInGetTrademarkLogoEvent(): void
    {
        $event = new GetTrademarkLogoEvent('existing value');

        $this->fixture->getLogo($event);

        $value = $event->getValue();
        self::assertNotEmpty($value);
        self::assertStringContainsString('<svg', $value);
        self::assertStringNotContainsString('existing value', $value);
    }

    #[Test]
    #[TestDox('getText method overwrites existing value in GetTrademarkTextEvent')]
    public function getTextMethodOverwritesExistingValueInGetTrademarkTextEvent(): void
    {
        $event = new GetTrademarkTextEvent('existing value');

        $this->fixture->getText($event);

        $value = $event->getValue();
        self::assertNotEmpty($value);
        self::assertStringContainsString('<svg', $value);
        self::assertStringNotContainsString('existing value', $value);
    }

    #[Test]
    #[TestDox('getLogo method sets public frontend specific eagle SVG')]
    public function getLogoMethodSetsPublicFrontendSpecificEagleSvg(): void
    {
        $event = new GetTrademarkLogoEvent();

        $this->fixture->getLogo($event);

        $value = $event->getValue();
        // Public frontend uses different eagle SVG with specific viewBox
        self::assertStringContainsString('viewBox="0 15 60 30"', $value);
        // Public frontend uses different eagle SVG with clip-path
        self::assertStringContainsString('<g clip-path="url(#clip0_3067_15379)">', $value);
        // Public frontend uses different eagle SVG with fill-rule and clip-rule
        self::assertStringContainsString('<path fill-rule="evenodd" clip-rule="evenodd"', $value);
        // Public frontend uses black flag colors
        self::assertStringContainsString('fill="black"', $value);
    }

    #[Test]
    #[TestDox('getText method sets public frontend specific text SVG')]
    public function getTextMethodSetsPublicFrontendSpecificTextSvg(): void
    {
        $event = new GetTrademarkTextEvent();

        $this->fixture->getText($event);

        $value = $event->getValue();
        // Public frontend uses different text SVG with specific dimensions
        self::assertStringContainsString('height="60"', $value);
        self::assertStringContainsString('width="105"', $value);
        self::assertStringContainsString('viewBox="0 0 105 32"', $value);
        // Public frontend uses text element instead of path-based text
        self::assertStringContainsString('<text x="50%" y="12"', $value);
        self::assertStringContainsString('text-anchor="middle"', $value);
        self::assertStringContainsString('font-size="24"', $value);
        self::assertStringContainsString('font-family="Arial, sans-serif"', $value);
        self::assertStringContainsString('GSB', $value);
    }

    #[Test]
    #[TestDox('getLogo method sets public frontend specific flag colors')]
    public function getLogoMethodSetsPublicFrontendSpecificFlagColors(): void
    {
        $event = new GetTrademarkLogoEvent();

        $this->fixture->getLogo($event);

        $value = $event->getValue();
        // Public frontend uses black flag colors (all three stripes)
        self::assertStringContainsString('fill="black"', $value);
        // Check that all three flag stripes are black
        $blackFillCount = substr_count($value, 'fill="black"');
        self::assertGreaterThanOrEqual(3, $blackFillCount);
    }

    #[Test]
    #[TestDox('getText method uses text element with GSB content')]
    public function getTextMethodUsesTextElementWithGsbContent(): void
    {
        $event = new GetTrademarkTextEvent();

        $this->fixture->getText($event);

        $value = $event->getValue();
        // Public frontend uses text element with "GSB" content
        self::assertStringContainsString('<text', $value);
        self::assertStringContainsString('>GSB<', $value);
        // Check text positioning and styling
        self::assertStringContainsString('x="50%"', $value);
        self::assertStringContainsString('y="12"', $value);
        self::assertStringContainsString('text-anchor="middle"', $value);
    }
}
