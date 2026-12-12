// デバウンスユーティリティ
function debounce(fn, delay) {
  let timer;
  return function (...args) {
    clearTimeout(timer);
    timer = setTimeout(() => fn.apply(this, args), delay);
  };
}

// ハンバーガーメニュー
document.addEventListener("DOMContentLoaded", () => {
  const headerLogo = document.querySelector('.header__logo');
  const drawerIcon = document.querySelector('.drawer__icon');
  const drawer = document.querySelector('.drawer');
  const drawerNavItem = document.querySelectorAll('.drawer__body a[href^="#"]');
  const headerEl = document.querySelector('header');
  const headerHeight = headerEl ? headerEl.offsetHeight : 0;
  const breakpoint = 768;
  let isMenuOpen = false;
  let isMenuOpenAtBreakpoint = false;

  if (!drawerIcon || !drawer || !headerLogo) {
    return;
  }

  //メニューを開くアニメーション
  const openMenu = () => {
    if (!drawer.classList.contains("js-show")) {
      drawer.classList.add("js-show");
      drawerIcon.classList.add("js-show");
      headerLogo.classList.add("js-show");
    }
  };
  //メニューを閉じるアニメーション
  const closeMenu = () => {
    if (drawer.classList.contains("js-show")) {
      drawer.classList.remove("js-show");
      drawerIcon.classList.remove("js-show");
      headerLogo.classList.remove("js-show");
      isMenuOpen = false;
    }
  };
  //メニューの開閉動作
  const toggleMenu = () => {
    if (!drawer.classList.contains("js-show")) {
      openMenu();
    } else {
      closeMenu();
    }
  };
  //リサイズ処理
  const handleResize = () => {
    const windowWidth = window.innerWidth;
    if (windowWidth > breakpoint && isMenuOpenAtBreakpoint) {
      closeMenu();
    } else if (windowWidth <= breakpoint && drawer.classList.contains("js-show")) {
      isMenuOpenAtBreakpoint = true;
    }
  };
  //メニュー外クリック処理
  const clickOuter = (event) => {
    if (drawer.classList.contains("js-show") && !drawer.contains(event.target) && isMenuOpen) {
      closeMenu();
    } else if (drawer.classList.contains("js-show") && !drawer.contains(event.target)) {
      isMenuOpen = true;
    }
  };
  //該当箇所までスクロール
  const linkScroll = (target) => {
    if (target) {
      const targetPosition = target.getBoundingClientRect().top + window.scrollY;
      const offsetPosition = targetPosition - headerHeight;
      window.scrollTo({
        top: offsetPosition,
        behavior: "smooth"
      });
    }
  };

  //アイコン クリック時
  drawerIcon.addEventListener("click", toggleMenu);
  //画面幅リサイズ時
  window.addEventListener("resize", debounce(handleResize, 200));
  //メニュー外クリック時
  document.addEventListener("click", clickOuter);
  //ページ内リンクメニュー クリック時
  drawerNavItem.forEach(item => {
    item.addEventListener("click", event => {
      event.preventDefault();
      closeMenu();
      const targetItem = document.querySelector(item.getAttribute("href"));
      linkScroll(targetItem);
    });
  });

});

// CF7 select placeholder color toggle
// ドロワーは iron.js が持つようになり、上のブロックは .drawer__icon が無いと
// 早期returnする。この処理を中に置いたままだと巻き添えで止まるので外に出す。
document.addEventListener("DOMContentLoaded", () => {
  const formSelects = document.querySelectorAll('.contact-form select');
  const togglePlaceholderState = (select) => {
    if (select.value === "") {
      select.classList.add("is-placeholder");
    } else {
      select.classList.remove("is-placeholder");
    }
  };
  formSelects.forEach(select => {
    togglePlaceholderState(select);
    select.addEventListener("change", () => togglePlaceholderState(select));
  });
});

// Swiper
let fvPrevIndex = 0;
const mainFv = new Swiper('.main-fv__swiper', {
  direction: 'vertical',

  speed: 0,
  effect: "fade",
  allowTouchMove: true,
  loop: true,

  autoplay: {
    delay: 3000,
    stopOnLastSlide: false,
    disableOnInteraction: true,
    reverseDirection: false,
  },

  centeredSlides: true,
  slidesPerView: "1",
  spaceBetween: 30,

  pagination: {
    el: ".swiper-pagination",
    clickable: true,
    type: "bullets"
  },
  navigation: {
    prevEl: ".swiper-button-prev",
    nextEl: ".swiper-button-next"
  },
  scrollbar: {
    el: ".swiper-scrollbar",
    hide: true,
    draggable: true
  },

  on: {
    init: function () {
      fvPrevIndex = this.activeIndex;
      if (this.slides[this.activeIndex]) {
        this.slides[this.activeIndex].classList.add('is-fv-no-anim');
      }
      this.autoplay.stop();
      const swiper = this;
      setTimeout(() => {
        swiper.slideNext();
        swiper.autoplay.start();
      }, 2000);
    },
    slideChangeTransitionStart: function () {
      this.slides.forEach(slide => {
        slide.classList.remove('is-fv-no-anim');
        slide.classList.remove('is-fv-prev');
      });
      if (this.slides[fvPrevIndex]) {
        this.slides[fvPrevIndex].classList.add('is-fv-prev');
      }
      fvPrevIndex = this.activeIndex;
    },
  },
});

// GSAPアニメーション（ScrollTrigger）
window.addEventListener('load', function () {
  gsap.registerPlugin(ScrollTrigger);

  // 左からクリップアニメーション
  document.querySelectorAll('.animated__clipView').forEach(item => {
    ScrollTrigger.create({
      trigger: item,
      start: "top 60%",
      onEnter: () => item.classList.add("js-show")
    });
  });

  // 上からフェードイン
  document.querySelectorAll('.animated__fadeIn-up').forEach(item => {
    ScrollTrigger.create({
      trigger: item,
      start: "top 70%",
      markers: false,
      onEnter: () => item.classList.add("js-show")
    });
  });

  // 下からフェードイン
  document.querySelectorAll('.animated__fadeIn-down').forEach(item => {
    ScrollTrigger.create({
      trigger: item,
      start: "top 70%",
      markers: false,
      onEnter: () => item.classList.add("js-show")
    });
  });
});

// about-page
const aboutSwiper = new Swiper('.about-swiper__swiper', { //swiperの名前
  //切り替えのモーション
  speed: 1000, //表示切り替えのスピード
  effect: "slide", //切り替えのmotion (※1)
  allowTouchMove: true, // スワイプで表示の切り替えを有効に

  //最後→最初に戻るループ再生を有効に
  loop: true,
  //自動スライドについて
  autoplay: {
    delay: 2000,
    disableOnInteraction: false,
    reverseDirection: true,
    pauseOnMouseEnter: false,
  },

  //表示について
  centeredSlides: false,
  slidesPerView: "auto",
  spaceBetween: 4,



  // ブレイクポイントによって変える
  breakpoints: {
    768: {
      centeredSlides: true,
      slidesPerView: "auto",
      spaceBetween: 10,
    },

  }
});

