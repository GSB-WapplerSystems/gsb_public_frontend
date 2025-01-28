// SPDX-FileCopyrightText: 2025 Bundesrepublik Deutschland, vertreten durch das BMI/ITZBund
//
// SPDX-License-Identifier: GPL-3.0-or-later

const ElTeaserLink = document.querySelectorAll('.teaser-link');
ElTeaserLink.forEach(function (element) {
  const elementClosest = element.closest('.teaser');
  if (elementClosest) {
    element.addEventListener('mouseover', function () {
      elementClosest.classList.add('teaser-active');
    });
    element.addEventListener('mouseout', function () {
      elementClosest.classList.remove('teaser-active');
    });
    element.addEventListener('focusin', function () {
      elementClosest.classList.add('teaser-active');
    });
    element.addEventListener('focusout', function () {
      elementClosest.classList.remove('teaser-active');
    });
  }
});
