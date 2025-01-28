// SPDX-FileCopyrightText: 2025 Bundesrepublik Deutschland, vertreten durch das BMI/ITZBund
//
// SPDX-License-Identifier: GPL-3.0-or-later

import {
  openNavMessage,
  closeNavMessage,
  openTitleMessage,
  closeTitleMessage,
  openButtonMessage,
  closeButtonMessage
} from './../../i18n.js';

function mainnav() {
  const dropdown = document.getElementById('main-menu');
  const body = document.querySelector('body');
  const headerWrapper = document.querySelector('.header-wrapper');
  const navbarToggler = document.querySelector('.navbar-toggler');
  const navbarTogglerText = document.querySelector('.navbar-toggler span.txt > .visually-hidden');

  // Function to update nav state and text
  function updateNavState(isOpen) {
    if (isOpen) {
      body.classList.add('active-nav-body');
      headerWrapper.classList.add('active-nav');
      navbarToggler.setAttribute('title', closeTitleMessage);
      navbarTogglerText.textContent = closeNavMessage;
    } else {
      body.classList.remove('active-nav-body');
      headerWrapper.classList.remove('active-nav');
      navbarToggler.setAttribute('title', openTitleMessage);
      navbarTogglerText.textContent = openNavMessage;
    }
  }

  dropdown.addEventListener('show.bs.dropdown', () => updateNavState(true));
  dropdown.addEventListener('hide.bs.dropdown', () => updateNavState(false));

  const buttonOpenElements = document.querySelectorAll('.btn-open');
  buttonOpenElements.forEach(element => {
    const buttonText = element.firstElementChild;

    element.addEventListener('click', () => {
      buttonText.textContent = (buttonText.textContent === closeButtonMessage)
        ? openButtonMessage
        : closeButtonMessage;
    });
  });
}

// Initialize the navigation if the menu exists
if (document.querySelector('#main-menu')) {
  mainnav();
}
