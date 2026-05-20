
/**
 * Apply .scrolled class to the body as the page is scrolled down
 */
// function toggleScrolled() {
//   const selectBody = document.querySelector('body');
//   const selectHeader = document.querySelector('#header');
//   if (!selectHeader.classList.contains('scroll-up-sticky') && !selectHeader.classList.contains('sticky-top') && !selectHeader.classList.contains('fixed-top')) return;
//   window.scrollY > 100 ? selectBody.classList.add('scrolled') : selectBody.classList.remove('scrolled');
// }

// document.addEventListener('scroll', toggleScrolled);
// window.addEventListener('load', toggleScrolled);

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

// /**
//  * Hide mobile nav on same-page/hash links
//  */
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
document.querySelectorAll('.navmenu .toggle-dropdown').forEach(navmenu => {
  navmenu.addEventListener('click', function (e) {
    e.preventDefault();
    this.parentNode.classList.toggle('active');
    this.parentNode.nextElementSibling.classList.toggle('dropdown-active');
    e.stopImmediatePropagation();
  });
});

var swiper = new Swiper(".serviceSwiper", {
  direction: "vertical",
  loop: true,
  speed: 800,
  autoHeight: true,
  autoplay: {
    delay: 5000,
    disableOnInteraction: false,
  },
  navigation: {
    nextEl: ".pc-nav-down",
    prevEl: ".pc-nav-up",
  },
});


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

// document.addEventListener('DOMContentLoaded', setActiveMenuItem);

// const showModal = () => {
//   Fancybox.show([{
//     src: "#dialog-content",
//     type: "inline"
//   }]);
// };

// document.querySelectorAll(".trigger").forEach(button => {
//   button.addEventListener("click", showModal);
// });

// setTimeout(showModal, 5000);


// document.addEventListener("DOMContentLoaded", function () {
//   Fancybox.bind("[data-fancybox]", {
//     // Your options here, if any
//   });
// });