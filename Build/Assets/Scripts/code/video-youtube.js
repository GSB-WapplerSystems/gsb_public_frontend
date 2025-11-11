// SPDX-FileCopyrightText: 2025 Bundesrepublik Deutschland, vertreten durch das BMI/ITZBund
//
// SPDX-License-Identifier: GPL-3.0-or-later

function youtube() {
  const videoTube = document.querySelectorAll('.video-start-youtube');
  videoTube.forEach(function (element) {
    element.addEventListener('click', () => {
      const videoTube = element.closest('.dsgvo-youtube');
      const videoYouTube = element.closest('.video-youtube');
      const src = videoTube.getAttribute('data-src');
      const srcID = src.split('=');
      const dataTitle = videoTube.getAttribute('data-title');
      videoTube.remove();
      videoYouTube.innerHTML +=
          '<iframe src="https://www.youtube-nocookie.com/embed/' + srcID[1] +
          '?autoplay=1&amp;autohide=1&amp;controls=1&amp;enablejsapi=1" ' +
          'allowfullscreen="" width="1920" height="1080" class="video-embed-item" ' +
          'referrerpolicy="strict-origin-when-cross-origin" ' +
          'title="' + dataTitle + '" allow="fullscreen; picture-in-picture" ' +
          'style="max-width: 100%;height: auto;aspect-ratio: 16/9;"></iframe>';
    });
  });
}

if (document.querySelector('.video-youtube')) {
  youtube();
}
