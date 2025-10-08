// SPDX-FileCopyrightText: 2025 Bundesrepublik Deutschland, vertreten durch das BMI/ITZBund
//
// SPDX-License-Identifier: GPL-3.0-or-later

const prefix = document.currentScript.src.replace(/\/JavaScripts\/.*\.js.*/, '');
const image = `${prefix}/Images/mejs-controls-gsb.svg`;

function mediaelements() {
  const language = document.querySelector('html').getAttribute('lang');
  if (language === 'de') {
    // eslint-disable-next-line no-undef
    mejs.i18n.language('de');
  } else {
    // eslint-disable-next-line no-undef
    mejs.i18n.language('en');
  }

  const videoPlayerElements = document.querySelectorAll('.video-local video');
  if (videoPlayerElements.length > 0) {
    videoPlayerElements.forEach((videoElement) => {
      // eslint-disable-next-line no-undef
      new MediaElementPlayer(videoElement, {
        features: [
          'playpause',
          'progress',
          'current',
          'duration',
          'tracks',
          'a11y',
          'volume',
          'fullscreen'
        ],
        toggleCaptionsButtonWhenOnlyOne: true,
        hideVolumeOnTouchDevices: false,
        iconSprite: image,
        enableKeyboard: true,
        success: (mediaElement, originalNode, instance) => {
          const container = instance.container;

          const captionsButton = container.querySelector('.mejs__captions-button');
          if (captionsButton) {
            const captionsMenu = container.querySelector('.mejs__captions-selector');
            if (captionsMenu) {
              captionsMenu.style.display = 'none';
              captionsMenu.setAttribute('aria-hidden', 'true');
              captionsMenu.querySelectorAll('input, label, [tabindex]')
              .forEach(el => el.setAttribute('tabindex', '-1'));
            }

            const svgUse = captionsButton.querySelector('svg use');
            if (svgUse) {
              const updateCaptionsIcon = () => {
                const isEnabled = captionsButton.classList.contains('mejs__captions-enabled');
                const newHref = `${image}#${isEnabled ? 'icon-captions-fill' : 'icon-captions'}`;
                svgUse.setAttribute('href', newHref);
                svgUse.setAttribute('xlink:href', newHref);
              };

              updateCaptionsIcon();
              const observer = new MutationObserver(updateCaptionsIcon);
              observer.observe(captionsButton, {
                attributes: true,
                attributeFilter: ['class']
              });
            }
          }

          const timeRail = container.querySelector('.mejs__time-total[role="slider"]');
          if (timeRail) {
            timeRail.addEventListener('keydown', (e) => {
              if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
                e.stopImmediatePropagation();
                e.preventDefault();

                const step = 5;
                let newTime = mediaElement.currentTime + (e.key === 'ArrowRight' ? step : -step);
                newTime = Math.max(0, Math.min(mediaElement.duration || 0, newTime));

                if (typeof mediaElement.fastSeek === 'function') {
                  mediaElement.fastSeek(newTime);
                } else {
                  mediaElement.setCurrentTime(newTime);
                }
              }
            }, true);
          }
        }

      });
    });
  }

  const audioPlayer = document.querySelectorAll('.audio-local audio');
  if (document.querySelector('.audio-local audio')) {
    audioPlayer.forEach(function (audioPlayer) {
      // eslint-disable-next-line no-undef
      new MediaElementPlayer(audioPlayer, {
        features: [
          'playpause',
          'progress',
          'current',
          'duration',
          'tracks',
          'a11y',
          'volume',
          'fullscreen'
        ],
        toggleCaptionsButtonWhenOnlyOne: true,
        audioVolume: 'vertical',
        hideVolumeOnTouchDevices: false,
        iconSprite: image
      });
    });
  }
}

if (document.querySelector('audio, video')) {
  mediaelements();
}

if (document.querySelector('.mejs__poster-img')) {
  document.querySelector('.mejs__poster-img').setAttribute('alt', '');
}
