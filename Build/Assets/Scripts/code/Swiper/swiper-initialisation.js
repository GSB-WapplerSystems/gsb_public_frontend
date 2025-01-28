import Swiper from 'swiper/bundle';
import {
  firstSlideMessage,
  lastSlideMessage,
  nextSlideMessage,
  paginationBulletMessage,
  prevSlideMessage
} from '../i18n.js';

import getCustomizationOptions from './swiper-helper.js';

const SWIPER_CLASSES = {
  pagination: '.swiper-pagination',
  nextButton: '.swiper-button-next',
  prevButton: '.swiper-button-prev',
  slide: '.swiper-slide',
  modalSwiper: '.modalSwiper'
};

const createPagination = swiper => {
  const options = {
    el: SWIPER_CLASSES.pagination,
    clickable: true,
    bulletElement: 'a',
    dynamicBullets: true,
  };

  if (getCustomizationOptions(swiper).type === 'num') {
    options.renderBullet = (index, className) => `<span class="${className}">${index + 1}</span>`;
  }

  return options;
};

const getBreakpoints = (columns) => {
  const breakpoints = {
    '1': {},
    '2': {
      576: {slidesPerView: 1, slidesPerGroup: 1, spaceBetween: 0},
      768: {slidesPerView: 2, slidesPerGroup: 2, spaceBetween: 20}
    },
    '3': {
      576: {slidesPerView: 1, slidesPerGroup: 1, spaceBetween: 0},
      768: {slidesPerView: 2, slidesPerGroup: 2, spaceBetween: 20},
      1280: {slidesPerView: 3, slidesPerGroup: 3, spaceBetween: 30}
    },
    '4': {
      576: {slidesPerView: 1, slidesPerGroup: 1, spaceBetween: 0},
      768: {slidesPerView: 2, slidesPerGroup: 2, spaceBetween: 20},
      1024: {slidesPerView: 3, slidesPerGroup: 3, spaceBetween: 30},
      1280: {slidesPerView: 4, slidesPerGroup: 4, spaceBetween: 40}
    }
  };

  return breakpoints[columns] || breakpoints['4']; // Default to 4 columns
};

const handleSlideChange = (swiper) => {
  const slides = swiper.slides;
  slides.forEach((slide, index) => {
    if (index === swiper.activeIndex) {
      slide.setAttribute('role', 'group');
      slide.removeAttribute('aria-hidden');
    } else {
      slide.removeAttribute('role');
      slide.setAttribute('aria-hidden', 'true');
    }
  });
};

const setTabIndexForNavigation = (tabIndex) => {
  const swiperNavigation = document.querySelectorAll('.swiper-button, .swiper-pagination-bullet');
  swiperNavigation.forEach(element => {
    element.setAttribute('tabindex', tabIndex);
  });
};

const initSwiper = (swiperElement, index) => {
  const isFadeEffect = swiperElement.className.includes('swiper-fade-col-');
  const {columns} = getCustomizationOptions(swiperElement);

  const swiperConfig = {
    autoHeight: false,
    slidesPerView: 1,
    slidesPerGroup: 1,
    watchOverflow: true,
    pagination: createPagination(swiperElement),
    navigation: {
      nextEl: SWIPER_CLASSES.nextButton,
      prevEl: SWIPER_CLASSES.prevButton
    },
    keyboard: {enabled: true},
    a11y: {
      prevSlideMessage,
      nextSlideMessage,
      firstSlideMessage,
      lastSlideMessage,
      paginationBulletMessage,
      slideLabelMessage: '',
      slideRole: 'listitem'
    },
    on: {
      afterInit: () => setTabIndexForNavigation(-1),
      slideChange: handleSlideChange
    },
  };

  if (isFadeEffect) {
    swiperConfig.effect = 'fade';
    swiperConfig.crossFade = true;
  } else {
    swiperConfig.breakpoints = getBreakpoints(columns);
  }

  return new Swiper(`.swiper-slide-${index}`, swiperConfig);
};

const initSwiperThumbs = () => {
  document.querySelectorAll(".swiper-container").forEach((container) => {
    const bottomSwiper = new Swiper(container.querySelector(".bottomSwiper"), {
      spaceBetween: 10,
      slidesPerView: 2,
      freeMode: true,
      watchSlidesProgress: true,
      breakpoints: {
        768: {slidesPerView: 3},
        992: {slidesPerView: 4},
        1200: {slidesPerView: 5},
      },
      a11y: {slideRole: 'listitem'},
    });

    new Swiper(container.querySelector(".topSwiper"), {
      spaceBetween: 10,
      effect: "fade",
      a11y: {
        prevSlideMessage,
        nextSlideMessage,
        firstSlideMessage,
        lastSlideMessage,
        paginationBulletMessage,
        slideLabelMessage: '',
        slideRole: 'group'
      },
      pagination: {
        el: container.querySelector(".swiper-pagination"),
        type: "fraction",
      },
      navigation: {
        nextEl: SWIPER_CLASSES.nextButton,
        prevEl: SWIPER_CLASSES.prevButton
      },
      thumbs: {swiper: bottomSwiper},
      on: {
        afterInit: handleSlideChange,
        slideChange: handleSlideChange,
      },
    });
  });
};

document.addEventListener('DOMContentLoaded', () => {
  if (document.querySelector('.swiper-raw')) {
    document.querySelectorAll('.swiper-raw').forEach((swiperElement, index) => {
      swiperElement.classList.add(`swiper-slide-${index}`);
      initSwiper(swiperElement, index);
    });
  }

  if (document.querySelector('.swiper-container')) {
    initSwiperThumbs();
  }
});
