// SPDX-FileCopyrightText: 2025 Bundesrepublik Deutschland, vertreten durch das BMI/ITZBund
//
// SPDX-License-Identifier: GPL-3.0-or-later

const totop = document.querySelector('.totop');

addEventListener('scroll', function () {
  const scrollTop = window.scrollY;
  const docHeight = document.body.offsetHeight;
  const winHeight = window.innerHeight;
  const scrollPercent = scrollTop / (docHeight - winHeight);
  const degrees = scrollPercent * 360;
  document.querySelector('.bg').style.background = `#fff conic-gradient(var(--bs-secondary) ${degrees}deg, #fff ${degrees}deg) center center / 60px`;
  if (scrollTop > 250) {
    totop.classList.add('on');
  } else {
    totop.classList.remove('on');
  }
});
