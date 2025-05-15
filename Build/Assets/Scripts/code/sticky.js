// SPDX-FileCopyrightText: 2025 Bundesrepublik Deutschland, vertreten durch das BMI/ITZBund
//
// SPDX-License-Identifier: GPL-3.0-or-later

const body = document.querySelector('body');
const header = document.querySelector('.header-wrapper');
let headerHeight = header.offsetHeight;

// Add sticky class on scroll based on header height
window.addEventListener('scroll', () => {
  const scrollSticky = window.scrollY;
  if (scrollSticky > headerHeight) {
    body.classList.add('sticky');
  } else {
    body.classList.remove('sticky');
  }
});

// Function to update body padding based on header height and screen width
function updatePadding() {
  headerHeight = header.offsetHeight;
  body.style.paddingTop = headerHeight / 16 + 'rem';
}

// Call on page load
setTimeout(() => {
  updatePadding();
}, 50);

// Call on page resize
window.addEventListener('resize', () => {
  setTimeout(updatePadding, 50); // Debounce the padding update slightly
});

