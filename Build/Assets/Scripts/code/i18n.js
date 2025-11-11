// SPDX-FileCopyrightText: 2025 Bundesrepublik Deutschland, vertreten durch das BMI/ITZBund
//
// SPDX-License-Identifier: GPL-3.0-or-later

const lang = document.querySelector('html')?.getAttribute('lang') || 'en';
const messages = {
  de: {
    prevSlide: 'Vorherigen Inhalt anzeigen',
    nextSlide: 'Nächsten Inhalt anzeigen',
    firstSlide: 'Das ist der erste Inhalt',
    lastSlide: 'Das ist der letzte Inhalt',
    paginationBullet: 'Gehe zu Inhalt {{index}}',
    openNav: 'öffnen',
    closeNav: 'schließen',
    openTitle: 'Menü öffnen',
    closeTitle: 'Menü schließen',
    openButton: 'Untermenü öffnen',
    closeButton: 'Untermenü schließen',
    toTopText: 'Nach oben'
  },
  en: {
    prevSlide: 'Show previous slide',
    nextSlide: 'Show next slide',
    firstSlide: 'This is the first slide',
    lastSlide: 'This is the last slide',
    paginationBullet: 'Go to slide {{index}}',
    openNav: 'Open',
    closeNav: 'Close',
    openTitle: 'Open menu',
    closeTitle: 'Close menu',
    openButton: 'Open Submenu',
    closeButton: 'Close Submenu',
    toTopText: 'To top'
  }
};
const currentMessages = messages[lang] || messages.en;
export const {
  prevSlide: prevSlideMessage,
  nextSlide: nextSlideMessage,
  firstSlide: firstSlideMessage,
  lastSlide: lastSlideMessage,
  paginationBullet: paginationBulletMessage,
  openNav: openNavMessage,
  closeNav: closeNavMessage,
  openTitle: openTitleMessage,
  closeTitle: closeTitleMessage,
  openButton: openButtonMessage,
  closeButton: closeButtonMessage,
  toTopText: toTopTextMessage
} = {
  ...messages.en,
  ...currentMessages
};
