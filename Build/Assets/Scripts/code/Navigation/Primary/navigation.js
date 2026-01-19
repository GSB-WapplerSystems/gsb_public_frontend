// SPDX-FileCopyrightText: 2025 Bundesrepublik Deutschland, vertreten durch das BMI/ITZBund
//
// SPDX-License-Identifier: GPL-3.0-or-later

import {
  closeButtonMessage,
  closeNavMessage,
  closeTitleMessage,
  openButtonMessage,
  openNavMessage,
  openTitleMessage
} from './../../i18n.js';

function toggleNavState(isShow, body, headerWrapper, navbarToggler, navbarTogglerText, openTitle, closeTitle, openNav, closeNav) {
  body.classList.toggle('active-nav-body', isShow);
  headerWrapper.classList.toggle('active-nav', isShow);
  navbarToggler.setAttribute('title', isShow ? closeTitle : openTitle);
  navbarTogglerText.textContent = isShow ? closeNav : openNav;
}

function handleDropdownVisibility(element, showCallback, hideCallback) {
  element.addEventListener('show.bs.dropdown', showCallback);
  element.addEventListener('hide.bs.dropdown', hideCallback);
}

function mainNavigationDesktop() {
  const body = document.body;
  const headerWrapper = document.querySelector('.header-wrapper');

  document.querySelectorAll('.mainnav-desktop-item').forEach(item => {
    handleDropdownVisibility(item,
      () => setTimeout(() => body.classList.add('active-nav-body', headerWrapper.classList.add('active-nav')), 0),
      () => body.classList.remove('active-nav-body', headerWrapper.classList.remove('active-nav'))
    );
  });
}

function mainNavigationMobile() {
  const body = document.body;
  const headerWrapper = document.querySelector('.header-wrapper');
  const navbarToggler = document.querySelector('.navbar-toggler');
  const navbarTogglerText = document.querySelector('.navbar-toggler span.txt > .visually-hidden');
  const dropdown = document.getElementById('main-menu');

  handleDropdownVisibility(dropdown,
    () => toggleNavState(true, body, headerWrapper, navbarToggler, navbarTogglerText, openTitleMessage, closeTitleMessage, openNavMessage, closeNavMessage),
    () => toggleNavState(false, body, headerWrapper, navbarToggler, navbarTogglerText, openTitleMessage, closeTitleMessage, openNavMessage, closeNavMessage)
  );

  document.querySelectorAll('.btn-open').forEach(button => {
    button.firstElementChild.textContent = openButtonMessage;
    button.addEventListener('click', () => {
      const buttonText = button.firstElementChild;
      buttonText.textContent = buttonText.textContent === closeButtonMessage ? openButtonMessage : closeButtonMessage;
    });
  });

  document.querySelectorAll('.main-menu-desktop .btn-close').forEach(button => {
    button.addEventListener('click', () => document.querySelector('.first-nav-btn.show')?.click());
  });

  document.querySelectorAll('.subnav-children .hassub').forEach(subButton => {
    subButton.addEventListener('click', () => {
      document.querySelectorAll('.subnav-children .subnav-children.show').forEach(subNav => {
        const previousSibling = subNav.previousElementSibling;
        previousSibling.classList.add('collapsed');
        previousSibling.toggleAttribute('aria-expanded');
        subNav.classList.remove('show');
      });
    });
  });
}

function resize() {
  const mediaQuery = window.matchMedia('(min-width: 62rem)');
  const body = document.body;
  const headerWrapper = document.querySelector('.header-wrapper');

  const mediaQueryListener = () => {
    const navbarToggler = document.querySelector('.navbar-toggler.show');
    const firstNavShow = document.querySelector('.first-nav.show');

    if (mediaQuery.matches) {
      navbarToggler?.click();
      firstNavShow?.click();
    } else {
      firstNavShow?.click();
      navbarToggler?.click();
    }

    body.classList.remove('active-nav-body');
    headerWrapper.classList.remove('active-nav');
  };

  mediaQuery.addEventListener('change', mediaQueryListener);
  mediaQueryListener(mediaQuery);
}

function toggleAriaLabelAndTitle(element, openLabel, closeLabel) {
  const currentLabel = element.getAttribute('title');
  const newLabel = currentLabel === openLabel ? closeLabel : openLabel;
  element.setAttribute('title', newLabel);
}

document.querySelectorAll('.first-nav-btn, .first-child-btn, .dropdown-item-btn').forEach(button => {
  button.setAttribute('title', openButtonMessage);
  button.addEventListener('click', () => {
    button.closest('ul').querySelectorAll(':scope > .first-nav-btn, .first-child-btn, .dropdown-item-btn').forEach(siblingButtons => {
      if (siblingButtons !== button) siblingButtons.setAttribute('title', openButtonMessage);
    });
    toggleAriaLabelAndTitle(button, openButtonMessage, closeButtonMessage);
  });
});

// Initialization
if (document.querySelector('.mainnav-desktop')) {
  mainNavigationDesktop();
}

if (document.getElementById('main-menu')) {
  mainNavigationMobile();
}

resize();
