
/**
 * Apply .scrolled class to the body as the page is scrolled down
 */
function toggleScrolled() {
  const body = document.querySelector('body');
  const header = document.querySelector('#header');
  const topBar = document.querySelector('#header .top-bar');

  if (window.scrollY > 100) {
    body.classList.add('scrolled');
    header.classList.add('sticky');
    if (topBar) topBar.style.display = 'none';
  } else {
    body.classList.remove('scrolled');
    header.classList.remove('sticky');
    if (topBar) topBar.style.display = 'flex'; // use 'flex' to restore alignment
  }
}

document.addEventListener('scroll', toggleScrolled);
window.addEventListener('load', toggleScrolled);


/**
 * Mobile nav toggle
 */
const mobileNavToggleBtn = document.querySelector('.mobile-nav-toggle');

function mobileNavToogle() {
  document.querySelector('body').classList.toggle('mobile-nav-active');
  mobileNavToggleBtn.classList.toggle('bi-list');
  mobileNavToggleBtn.classList.toggle('bi-x');
}
mobileNavToggleBtn.addEventListener('click', mobileNavToogle);

/**
 * Hide mobile nav on same-page/hash links
 */
document.querySelectorAll('#navmenu a').forEach(navmenu => {
  navmenu.addEventListener('click', () => {
    if (document.querySelector('.mobile-nav-active')) {
      mobileNavToogle();
    }
  });

});

/**
 * Toggle mobile nav dropdowns
 */
document.querySelectorAll('.navmenu .toggle-dropdown').forEach(navmenu => {
  navmenu.addEventListener('click', function (e) {
    e.preventDefault();
    this.parentNode.classList.toggle('active');
    this.parentNode.nextElementSibling.classList.toggle('dropdown-active');
    e.stopImmediatePropagation();
  });
});


if (document.querySelector('.portfolio-slider')) {
  var portfolioSlider = new Swiper(".portfolio-slider", {
    spaceBetween: 10,
    direction: 'horizontal',
    autoplay: {
      delay: 3000,
      disableOnInteraction: false,
    },
    loop: true,
    breakpoints: {
      320: { slidesPerView: 1 },
      576: { slidesPerView: 1 },
      768: { slidesPerView: 1 },
      992: { slidesPerView: 3 },
      1200: { slidesPerView: 4 },
    }
  });
}

if (document.querySelector('.partner-logo')) {
  var partnerLogo = new Swiper(".partner-logo", {
    spaceBetween: 40,
    grabCursor: true,
    a11y: false,
    freeMode: true,
    speed: 2000,
    loop: true,
    slidesPerView: "auto",
    autoplay: {
      delay: 0.5,
      disableOnInteraction: false,
    },
  });
}



if (document.querySelector('.testimonials-slider')) {
  var testimonialsSlider = new Swiper(".testimonials-slider", {
    slidesPerView: 1,
    spaceBetween: 10,
    allowTouchMove: true,
    pagination: {
      el: ".testimonial-section .swiper-pagination",
    },
    navigation: {
      nextEl: ".testimonial-section .swiper-button-next",
      prevEl: ".testimonial-section .swiper-button-prev",
    },
  });
}



function setActiveMenuItem() {
  const currentPath = window.location.pathname.replace(/\/$/, ''); // Remove trailing slash
  const navMenu = document.getElementById('navmenu');
  if (!navMenu) return;

  const links = navMenu.querySelectorAll('a[href]:not([href="javascript:;"])');

  links.forEach(link => {
    const linkPath = link.getAttribute('href').replace(/\/$/, '');

    // Remove any existing active class
    link.classList.remove('active');

    // Match exact or if current path starts with the linkPath (good for nested links)
    if (linkPath === currentPath) {
      link.classList.add('active');

      // If the link is inside a dropdown, also add 'active' to the parent <li>
      const parentLi = link.closest('.dropdown');
      if (parentLi) {
        parentLi.querySelector('a[href="javascript:;"]').classList.add('active');
      }
    }
  });
}

document.addEventListener('DOMContentLoaded', setActiveMenuItem);


const showModal = () => {
  Fancybox.show([{
    src: "#dialog-content",
    type: "inline"
  }]);
};

document.querySelectorAll(".trigger").forEach(button => {
  button.addEventListener("click", showModal);
});

setTimeout(showModal, 5000);


document.addEventListener("DOMContentLoaded", function () {
  Fancybox.bind("[data-fancybox]", {
    // Your options here, if any
  });
});