/**
 * SMP Sekolah Alam - Main JavaScript
 * Handles sticky nav, mobile menu, tabs, gallery lightbox, FAQ accordion & interactive UI
 */

document.addEventListener('DOMContentLoaded', () => {
  // 0. Preloader & Info Popup Modal Handler (Maklumat Pelayanan)
  const preloader = document.getElementById('preloader');
  const infoPopup = document.getElementById('infoPopupModal');
  const infoPopupClose = document.getElementById('infoPopupClose');
  const infoPopupBackdrop = document.getElementById('infoPopupBackdrop');

  // Helper untuk membuka Info Popup dengan animasi halus
  const openInfoPopup = () => {
    if (!infoPopup) return;
    infoPopup.style.display = 'flex';
    // Force reflow for smooth transition
    void infoPopup.offsetWidth;
    infoPopup.classList.add('active');
    infoPopup.setAttribute('aria-hidden', 'false');
    document.body.classList.add('popup-active');
  };

  // Helper untuk menutup Info Popup
  const closeInfoPopup = () => {
    if (!infoPopup) return;
    infoPopup.classList.remove('active');
    infoPopup.classList.add('closing');
    infoPopup.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('popup-active');

    setTimeout(() => {
      infoPopup.classList.remove('closing');
      infoPopup.style.display = 'none';
    }, 350);
  };

  // Event listener untuk tombol X dan klik di luar (Backdrop)
  if (infoPopupClose) {
    infoPopupClose.addEventListener('click', (e) => {
      e.stopPropagation();
      closeInfoPopup();
    });
  }

  if (infoPopupBackdrop) {
    infoPopupBackdrop.addEventListener('click', closeInfoPopup);
  }

  // Keyboard Escape untuk menutup pop-up
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && infoPopup && infoPopup.classList.contains('active')) {
      closeInfoPopup();
    }
  });

  // Preloader Logic (2 Detik Animasi)
  if (preloader) {
    const PRELOADER_DURATION = 2000; // Tepat 2000 milidetik (2 Detik)
    const startTime = Date.now();
    let isHidden = false;

    const hidePreloader = () => {
      if (isHidden) return;
      isHidden = true;

      const elapsed = Date.now() - startTime;
      const remaining = Math.max(0, PRELOADER_DURATION - elapsed);

      setTimeout(() => {
        preloader.classList.add('loaded');
        document.body.classList.remove('preloader-active');
        preloader.setAttribute('aria-hidden', 'true');

        setTimeout(() => {
          preloader.style.display = 'none';

          // Setelah preloader benar-benar selesai & menghilang, buka Pop-up Poster
          if (infoPopup) {
            setTimeout(openInfoPopup, 200);
          }
        }, 600); // Sinkron dengan CSS transition 0.6s
      }, remaining);
    };

    if (document.readyState === 'complete') {
      hidePreloader();
    } else {
      window.addEventListener('load', hidePreloader);
      // Fallback cadangan jika ada aset eksternal yang lambat dimuat
      setTimeout(hidePreloader, 3500);
    }
  } else if (infoPopup) {
    // Jika tidak ada preloader, buka setelah delay singkat
    setTimeout(openInfoPopup, 400);
  }

  // 1. Sticky Navbar on Scroll
  const navbar = document.querySelector('.navbar');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
      navbar?.classList.add('scrolled');
    } else {
      navbar?.classList.remove('scrolled');
    }
  });

  // 2. Mobile Menu Toggle & Off-canvas Drawer
  const mobileToggle = document.getElementById('mobileToggle') || document.querySelector('.mobile-toggle');
  const navMenu = document.getElementById('navMenu') || document.querySelector('.nav-menu');
  const navBackdrop = document.getElementById('navBackdrop');

  if (mobileToggle && navMenu) {
    const toggleIcon = mobileToggle.querySelector('i');

    const openMenu = () => {
      navMenu.classList.add('active');
      navBackdrop?.classList.add('active');
      mobileToggle.classList.add('active');
      document.body.style.overflow = 'hidden';
      if (toggleIcon) {
        toggleIcon.className = 'bi bi-x-lg';
      }
    };

    const closeMenu = () => {
      navMenu.classList.remove('active');
      navBackdrop?.classList.remove('active');
      mobileToggle.classList.remove('active');
      document.body.style.overflow = '';
      if (toggleIcon) {
        toggleIcon.className = 'bi bi-list';
      }
    };

    mobileToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      if (navMenu.classList.contains('active')) {
        closeMenu();
      } else {
        openMenu();
      }
    });

    if (navBackdrop) {
      navBackdrop.addEventListener('click', closeMenu);
    }

    // Track & Close Mobile Menu on Nav Link Click
    const trackNavClick = (sectionId) => {
      if (!sectionId) return;
      const cleanSection = sectionId.replace('#', '').trim();
      if (!cleanSection) return;

      try {
        const payload = JSON.stringify({ section: cleanSection });
        const origin = window.location.origin || '';
        const isSmpSubdir = window.location.pathname.includes('/smp-samba');
        const apiUrl = origin + (isSmpSubdir ? '/smp-samba' : '') + '/api/track_nav_click.php';

        if (navigator.sendBeacon) {
          const blob = new Blob([payload], { type: 'application/json' });
          navigator.sendBeacon(apiUrl, blob);
        } else {
          fetch(apiUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: payload,
            keepalive: true
          }).catch(() => { });
        }
      } catch (e) {
        // Non-blocking fallback
      }
    };

    document.querySelectorAll('.navbar .nav-link, .nav-menu a[href^="#"]').forEach(link => {
      link.addEventListener('click', () => {
        const href = link.getAttribute('href');
        if (href && href.startsWith('#')) {
          trackNavClick(href);
        }
        closeMenu();
      });
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && navMenu.classList.contains('active')) {
        closeMenu();
      }
    });

    window.addEventListener('resize', () => {
      if (window.innerWidth > 992 && navMenu.classList.contains('active')) {
        closeMenu();
      }
    });
  }

  // 3. Vision & Mission Tabs
  const tabBtns = document.querySelectorAll('.tab-btn');
  const tabPanes = document.querySelectorAll('.tab-pane');

  tabBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const target = btn.dataset.tab;

      tabBtns.forEach(b => b.classList.remove('active'));
      tabPanes.forEach(p => p.classList.remove('active'));

      btn.classList.add('active');
      document.getElementById(target)?.classList.add('active');
    });
  });

  // 4. Gallery Category Filter
  const filterBtns = document.querySelectorAll('.filter-btn');
  const galeriItems = document.querySelectorAll('.galeri-item');
  const galeriGrid = document.getElementById('galeriGrid');

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const category = btn.dataset.filter;

      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      galeriItems.forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
          item.style.display = 'block';
        } else {
          item.style.display = 'none';
        }
      });

      if (galeriGrid) {
        galeriGrid.scrollTo({ left: 0, behavior: 'smooth' });
      }
    });
  });

  // 5. Lightbox Modal Preview
  const lightbox = document.getElementById('lightboxModal');
  const lightboxImg = document.getElementById('lightboxImg');
  const lightboxCaption = document.getElementById('lightboxCaption');
  const lightboxClose = document.querySelector('.lightbox-close');

  if (lightbox) {
    document.querySelectorAll('.galeri-item').forEach(item => {
      item.addEventListener('click', () => {
        const img = item.querySelector('img');
        const title = item.querySelector('h5')?.innerText || '';

        if (img && lightboxImg) {
          lightboxImg.src = img.src;
          lightboxCaption.innerText = title;
          lightbox.classList.add('active');
        }
      });
    });

    const closeLightbox = () => {
      lightbox.classList.remove('active');
    };

    lightboxClose?.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', (e) => {
      if (e.target === lightbox) closeLightbox();
    });
  }

  // 6. FAQ Accordion Toggle
  const faqHeaders = document.querySelectorAll('.faq-header');

  faqHeaders.forEach(header => {
    header.addEventListener('click', () => {
      const item = header.parentElement;
      const isActive = item.classList.contains('active');

      // Close all items
      document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('active'));

      // Open clicked item if wasn't active
      if (!isActive) {
        item.classList.add('active');
      }
    });
  });

  // 7. Active Scrollspy for Navbar Links
  const sections = document.querySelectorAll('section[id]');
  window.addEventListener('scroll', () => {
    const scrollY = window.pageYOffset;

    sections.forEach(current => {
      const sectionHeight = current.offsetHeight;
      const sectionTop = current.offsetTop - 120;
      const sectionId = current.getAttribute('id');

      if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
        document.querySelector('.nav-menu a[href*=' + sectionId + ']')?.classList.add('active');
      } else {
        document.querySelector('.nav-menu a[href*=' + sectionId + ']')?.classList.remove('active');
      }
    });
  });

  // 8. Horizontal Slider Navigation Buttons (Fasilitas, Galeri & Prestasi)
  const setupSliderNav = (prevBtnId, nextBtnId, containerId) => {
    const prevBtn = document.getElementById(prevBtnId);
    const nextBtn = document.getElementById(nextBtnId);
    const container = document.getElementById(containerId);

    if (prevBtn && nextBtn && container) {
      prevBtn.addEventListener('click', () => {
        container.scrollBy({ left: -340, behavior: 'smooth' });
      });
      nextBtn.addEventListener('click', () => {
        container.scrollBy({ left: 340, behavior: 'smooth' });
      });
    }
  };

  setupSliderNav('programPrev', 'programNext', 'programGrid');
  setupSliderNav('galeriPrev', 'galeriNext', 'galeriGrid');
  setupSliderNav('testimoniPrev', 'testimoniNext', 'testimoniGrid');
  setupSliderNav('kontakPrev', 'kontakNext', 'kontakGrid');

  // 9. Hero Background & Content Clean Multi-Slide Carousel (Continuous 3 Seconds Loop with Arrow Navigation)
  const heroBgSlides = document.querySelectorAll('.hero-slide');
  const heroContentSlides = document.querySelectorAll('.hero-content-slide');
  const heroPrevBtn = document.getElementById('heroPrev');
  const heroNextBtn = document.getElementById('heroNext');

  let currentHeroSlide = 0;
  let heroTimer = null;
  const slideInterval = 3000; // 3 seconds continuous loop

  const showHeroSlide = (index) => {
    if (!heroBgSlides.length) return;
    const totalSlides = heroBgSlides.length;
    currentHeroSlide = (index + totalSlides) % totalSlides;

    // Toggle active classes on background slides
    heroBgSlides.forEach((slide, i) => {
      slide.classList.toggle('active', i === currentHeroSlide);
    });

    // Toggle active classes on centered text content slides
    heroContentSlides.forEach((slide, i) => {
      slide.classList.toggle('active', i === currentHeroSlide);
    });
  };

  const nextHeroSlide = () => {
    showHeroSlide(currentHeroSlide + 1);
  };

  const prevHeroSlide = () => {
    showHeroSlide(currentHeroSlide - 1);
  };

  const startHeroAutoplay = () => {
    if (heroBgSlides.length > 1 && !heroTimer) {
      heroTimer = setInterval(nextHeroSlide, slideInterval);
    }
  };

  const stopHeroAutoplay = () => {
    if (heroTimer) {
      clearInterval(heroTimer);
      heroTimer = null;
    }
  };

  const resetHeroAutoplay = () => {
    stopHeroAutoplay();
    startHeroAutoplay();
  };

  // Arrow button navigation
  if (heroPrevBtn) {
    heroPrevBtn.addEventListener('click', () => {
      prevHeroSlide();
      resetHeroAutoplay();
    });
  }

  if (heroNextBtn) {
    heroNextBtn.addEventListener('click', () => {
      nextHeroSlide();
      resetHeroAutoplay();
    });
  }

  // Continuous uninterrupted loop
  if (heroBgSlides.length > 1) {
    startHeroAutoplay();
  }
});
