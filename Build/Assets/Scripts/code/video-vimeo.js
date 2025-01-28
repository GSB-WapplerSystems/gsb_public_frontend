// SPDX-FileCopyrightText: 2025 Bundesrepublik Deutschland, vertreten durch das BMI/ITZBund
//
// SPDX-License-Identifier: GPL-3.0-or-later

function vimeo() {
  const videoVimeo = document.querySelectorAll('.video-start-vimeo');
  videoVimeo.forEach(function (element) {
    element.addEventListener('click', () => {
      const vimeoTube = element.closest('.dsgvo-vimeo');
      const videoVimeoTube = element.closest('.video-vimeo');
      const src = vimeoTube.getAttribute('data-src');
      const srcID = src.split('https://vimeo.com/');
      vimeoTube.remove();
      const dataTitle = vimeoTube.getAttribute('data-title');
      videoVimeoTube.innerHTML += '<iframe src="https://player.vimeo.com/video/' + srcID[1] + '?h=b74337f3a8&autoplay=1&title=0&byline=0&portrait=0" width="640" height="360" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" title="' + dataTitle + '" allowfullscreen></iframe>';
    });
  });
}

if (document.querySelector('.video-vimeo')) {
  vimeo();
}
