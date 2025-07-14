// SPDX-FileCopyrightText: 2025 Bundesrepublik Deutschland, vertreten durch das BMI/ITZBund
//
// SPDX-License-Identifier: GPL-3.0-or-later

const prefix = document.currentScript.src.replace(/\/JavaScripts\/.*\.js.*/, '');
const image = `${prefix}/Images/mejs-controls.svg`;

function mediaelements() {
  const language = document.querySelector('html').getAttribute('lang');
  if (language === 'de') {
    // eslint-disable-next-line no-undef
    mejs.i18n.language('de');
  } else {
    // eslint-disable-next-line no-undef
    mejs.i18n.language('en');
  }

  const videoPlayer = document.querySelectorAll('.video-local video');
  if (document.querySelector('.video-local video')) {
    videoPlayer.forEach(function (videoPlayer) {
      // eslint-disable-next-line no-undef
      new MediaElementPlayer(videoPlayer, {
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
        iPadUseNativeControls: true,
        iPhoneUseNativeControls: true,
        AndroidUseNativeControls: true,
        videoVolume: 'horizontal',
        nocookie: true,
        iconSprite: image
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
        iPadUseNativeControls: true,
        iPhoneUseNativeControls: true,
        AndroidUseNativeControls: true,
        audioVolume: 'horizontal',
        nocookie: true,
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

if (document.querySelector('.mejs__horizontal-volume-slider')) {
  document.querySelector('.mejs__horizontal-volume-slider').removeAttribute('href');
}
