// SPDX-FileCopyrightText: 2025 Bundesrepublik Deutschland, vertreten durch das BMI/ITZBund
//
// SPDX-License-Identifier: GPL-3.0-or-later

document.querySelector('html').classList.remove('no-js');
document.querySelector('html').classList.add('js');

const popupWindow = document.querySelectorAll('.popup-window');
Array.prototype.forEach.call(popupWindow, function (el) {
  el.onclick = function (e) {
    e.preventDefault();
    window.open(el.attributes.href.value, '', 'width=600,height=600');
  };
});

if (document.querySelector('.is-invalid')) {
  const IsInvalid = document.querySelector('.is-invalid');
  IsInvalid.focus();
}
