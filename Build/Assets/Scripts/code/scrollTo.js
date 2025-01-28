// SPDX-FileCopyrightText: 2025 Bundesrepublik Deutschland, vertreten durch das BMI/ITZBund
//
// SPDX-License-Identifier: GPL-3.0-or-later

// scrollIntoView and open for accordion elements chosen by url hash
function scrollIntoViewAccordion() {
  if (window.location.hash && document.querySelector('.accordion')) {
    const idArr = window.location.hash.split('#');
    const anchor = document.getElementById(idArr[1]);
    const anchorLink = anchor.parentNode.getElementsByTagName('a')[0];
    // eslint-disable-next-line no-undef
    const bsCollapse = new bootstrap.Collapse(anchor, {
      toggle: true
    });
    bsCollapse.show();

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
