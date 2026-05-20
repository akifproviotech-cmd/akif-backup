

/**
 * Mobile nav toggle
 */
// const mobileNavToggleBtn = document.querySelector('.mobile-nav-toggle');

// function mobileNavToogle() {
//   document.querySelector('body').classList.toggle('mobile-nav-active');
//   mobileNavToggleBtn.classList.toggle('bi-list');
//   mobileNavToggleBtn.classList.toggle('bi-x');
// }
// mobileNavToggleBtn.addEventListener('click', mobileNavToogle);

/**
 * Hide mobile nav on same-page/hash links
 */
// document.querySelectorAll('#navmenu a').forEach(navmenu => {
//   navmenu.addEventListener('click', () => {
//     if (document.querySelector('.mobile-nav-active')) {
//       mobileNavToogle();
//     }
//   });

// });

/**
 * Toggle mobile nav dropdowns
 */
// document.querySelectorAll('.navmenu .toggle-dropdown').forEach(navmenu => {
//   navmenu.addEventListener('click', function (e) {
//     e.preventDefault();
//     this.parentNode.classList.toggle('active');
//     this.parentNode.nextElementSibling.classList.toggle('dropdown-active');
//     e.stopImmediatePropagation();
//   });
// });


// if (document.querySelector('.bookSwiper')) {
//   var portfolioSlider = new Swiper(".bookSwiper", {
//     slidesPerView: 3,
//     spaceBetween: 10,
//     direction: 'horizontal',
//     autoplay: {
//       delay: 3000,
//       disableOnInteraction: false,
//     },
//     loop: true,
//     breakpoints: {
//       640: {
//         slidesPerView: 5,
//         spaceBetween: 10
//       }
//     }
//   });
// }
const swiper = new Swiper(".bookSwiper", {
  slidesPerView: 5,
  spaceBetween: 20,
  loop: true,
  autoplay: {
    delay: 2500,
    disableOnInteraction: false,
  },
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  breakpoints: {
    0: { slidesPerView: 1 },
    576: { slidesPerView: 2 },
    768: { slidesPerView: 3 },
    992: { slidesPerView: 4 },
    1200: { slidesPerView: 5 }
  }
});

const testimonialSwiper = new Swiper(".testimonial-swiper", {
  loop: true,
  autoplay: { delay: 4000, disableOnInteraction: false },
  pagination: { el: ".testimonial-swiper .swiper-pagination", clickable: true },
  navigation: {
    nextEl: ".testimonial-swiper .swiper-button-next",
    prevEl: ".testimonial-swiper .swiper-button-prev"
  }
});


// function setActiveMenuItem() {
//   const currentPath = window.location.pathname.replace(/\/$/, ''); // Remove trailing slash
//   const navMenu = document.getElementById('navmenu');
//   if (!navMenu) return;

//   const links = navMenu.querySelectorAll('a[href]:not([href="javascript:;"])');

//   links.forEach(link => {
//     const linkPath = link.getAttribute('href').replace(/\/$/, '');

//     // Remove any existing active class
//     link.classList.remove('active');

//     // Match exact or if current path starts with the linkPath (good for nested links)
//     if (linkPath === currentPath) {
//       link.classList.add('active');

//       // If the link is inside a dropdown, also add 'active' to the parent <li>
//       const parentLi = link.closest('.dropdown');
//       if (parentLi) {
//         parentLi.querySelector('a[href="javascript:;"]').classList.add('active');
//       }
//     }
//   });
// }

// document.addEventListener('DOMContentLoaded', setActiveMenuItem);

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