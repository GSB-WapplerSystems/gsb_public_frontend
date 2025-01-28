// SPDX-FileCopyrightText: 2025 Bundesrepublik Deutschland, vertreten durch das BMI/ITZBund
//
// SPDX-License-Identifier: GPL-3.0-or-later


function detachDesktop () {
  document.querySelector('.meta-desktop').appendChild(document.querySelector('.meta-item'));
}


function detachMobile () {
  document.querySelector('.meta-mobile').appendChild(document.querySelector('.meta-item'));
}

function resize () {
  // Initialize the media query
  const mediaQuery = window.matchMedia('(min-width: 62rem)');

  // Function to do something with the media query
  function mediaQueryListener (mediaQuery) {
    if (mediaQuery.matches) {
      detachDesktop();
    } else {
      detachMobile();
    }
  }

  // On change
  mediaQuery.addEventListener('change', mediaQueryListener);

  // On load
  mediaQueryListener(mediaQuery);
}

resize();
