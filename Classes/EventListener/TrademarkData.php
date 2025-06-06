<?php

// SPDX-FileCopyrightText: 2025 Bundesrepublik Deutschland, vertreten durch das BMI/ITZBund
//
// SPDX-License-Identifier: GPL-3.0-or-later

declare(strict_types=1);

/*
  * This file is part of the package itzbund/gsb-core of the GSB 11 Project by ITZBund.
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

namespace ITZBund\GsbPublicFrontend\EventListener;

use ITZBund\GsbCore\Event\GetTrademarkLogoEvent;
use ITZBund\GsbCore\Event\GetTrademarkTextEvent;

final class TrademarkData
{
    public function __construct() {}

    public function getLogo(GetTrademarkLogoEvent $event): void
    {
        $event->setValue('
            <svg data-name="eagle" height="21.78" id="eagle" viewBox="0 15 60 30" width="23.35" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" fill="currentColor">
                <g clip-path="url(#clip0_3067_15379)">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M23.7405 3.20163C23.9718 3.0695 24.2336 3 24.5 3C24.7664 3 25.0282 3.0695 25.2595 3.20163L36.7439 9.76457C36.9782 9.89844 37.1731 10.0919 37.3086 10.3253C37.4441 10.5587 37.5155 10.8238 37.5156 11.0937V23.3284L48.2282 29.4534C48.4617 29.5867 48.656 29.7792 48.7914 30.0115C48.9269 30.2437 48.9988 30.5075 49 30.7764V43.9023C48.9999 44.1722 48.9285 44.4372 48.793 44.6707C48.6574 44.9041 48.4626 45.0975 48.2282 45.2314L36.7439 51.7943C36.5126 51.9264 36.2508 51.9959 35.9844 51.9959C35.718 51.9959 35.4562 51.9264 35.2249 51.7943L24.5 45.6693L13.7751 51.7974C13.5438 51.9295 13.282 51.999 13.0156 51.999C12.7492 51.999 12.4874 51.9295 12.2561 51.7974L0.77175 45.2344C0.537386 45.1006 0.34257 44.9071 0.207042 44.6737C0.0715132 44.4403 8.70578e-05 44.1752 0 43.9053L0 30.7794C8.70578e-05 30.5095 0.0715132 30.2445 0.207042 30.011C0.34257 29.7776 0.537386 29.5842 0.77175 29.4503L11.4844 23.3284V11.0937C11.4845 10.8238 11.5559 10.5587 11.6914 10.3253C11.8269 10.0919 12.0218 9.89844 12.2561 9.76457L23.7405 3.20163ZM13.0156 25.9805L4.61825 30.7794L13.0156 35.5784L21.413 30.7794L13.0156 25.9805ZM22.9688 33.4193L14.5469 38.2305V47.8284L22.9688 43.0172V33.4193ZM26.0312 43.0172L34.4531 47.8284V38.2305L26.0312 33.4193V43.0172ZM27.587 30.7794L35.9844 35.5784L44.3817 30.7794L35.9844 25.9805L27.587 30.7794ZM34.4531 23.3284V13.7305L26.0312 18.5448V28.1426L34.4531 23.3284ZM22.9688 28.1426V18.5448L14.5469 13.7305V23.3284L22.9688 28.1426ZM16.1026 11.0937L24.5 15.8926L32.8974 11.0937L24.5 6.29476L16.1026 11.0937ZM45.9375 33.4193L37.5156 38.2305V47.8284L45.9375 43.0172V33.4193ZM11.4844 47.8284V38.2305L3.0625 33.4193V43.0172L11.4844 47.8284Z" fill="black"/>
                </g>
            </svg>
            <svg focusable="false" height="92" id="flag" preserveAspectRatio="none" role="img" viewBox="0 0 5.5 92" width="5.5" aria-hidden="true">
                <g data-name="bpa-flag">
                    <path d="M5.7 31H.3V.3h5.4Z" fill="black"></path>
                    <path d="M5.7 61.7H.3V31h5.4Z" fill="black"></path>
                    <path d="M5.7 92.3H.3V61.7h5.4Z" fill="black"></path>
                </g>
            </svg>
        ');
    }

    public function getText(GetTrademarkTextEvent $event): void
    {
        $event->setValue('
               <svg xmlns="http://www.w3.org/2000/svg" id="text" height="60" width="105" viewBox="0 0 105 32" aria-hidden="true" fill="currentColor">
  <text x="50%" y="12" text-anchor="middle" font-size="24" font-family="Arial, sans-serif">GSB</text>
</svg>

                ');
    }

}
