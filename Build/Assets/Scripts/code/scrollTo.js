// SPDX-FileCopyrightText: 2025 Bundesrepublik Deutschland, vertreten durch das BMI/ITZBund
//
// SPDX-License-Identifier: GPL-3.0-or-later

// scrollIntoView and open for accordion elements chosen by url hash
function scrollIntoViewAccordion() {
  if (window.location.hash) {
    const idArr = window.location.hash.split('#');
    const hashTarget = document.getElementById(idArr[1]);
    if (!hashTarget) {
      return;
    }
    const accordion = hashTarget.closest('.accordion');
    if (!accordion) {
      return;
    }
    const anchorLink = accordion.querySelector('[aria-controls=' + hashTarget.id + ']');
    if (!anchorLink) {
      return;
    }
    anchorLink.click();
    anchorLink.scrollIntoView({
      behavior: 'smooth'
    });

    anchorLink.focus();
  }
}

const box = document.querySelectorAll('.accordion-body > .frame');
box.forEach(function (element) {
  element.removeAttribute('id');
});

window.addEventListener('load', () => {
  scrollIntoViewAccordion();
});

if (document.querySelector('.accordion')) {
  const ScrollLink = document.querySelectorAll('.list-scroll a');
  ScrollLink.forEach(function (element) {
    element.addEventListener('click', function () {
      const idArr = element.hash.split('#');
      const anchor = document.getElementById(idArr[1]);
      const anchorLink = anchor.parentNode.getElementsByClassName('accordion-button')[0];
      anchorLink.click();
    });
  });
}
