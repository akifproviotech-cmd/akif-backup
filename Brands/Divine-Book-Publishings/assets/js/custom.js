const nav = document.querySelector(".navbar");

window.addEventListener("scroll", (e) => {
  if (window.scrollY > 100) {
    nav.classList.add("scrolled");
  } else {
    nav.style.animation = "navChange";
    nav.classList.remove("scrolled");
  }
});

if (document.querySelector(".swiperClass")) {
  var portfolioSlider = new Swiper(".swiperClass", {
    spaceBetween: 50,
    direction: "horizontal",
    autoplay: {
      delay: 3000,
      disableOnInteraction: false,
    },
    loop: true,
    breakpoints: {
      320: { slidesPerView: 1 },
      576: { slidesPerView: 1 },
      768: { slidesPerView: 3 },
      992: { slidesPerView: 4 },
      1200: { slidesPerView: 5 },
    },
  });
}


if (document.querySelector(".testClass")) {
  var portfolioSlider = new Swiper(".testClass", {
      effect: "cards",
      grabCursor: true,
  });
}


var swiper = new Swiper(".mySwiper", {
      effect: "cards",
      grabCursor: true,
    });

// navbar link active function

// const navigation = () => {
//   const navItems = document.querySelectorAll(".nav-item");
//   let pathName = window.location.pathname;

//   // Remove trailing slash unless it's the root '/'
//   if (pathName.length > 1 && pathName.endsWith("/")) {
//     pathName = pathName.slice(0, -1);
//   }

//   navItems.forEach((navItem) => {
//     let linkPath = new URL(navItem.href).pathname;

//     if (linkPath.length > 1 && linkPath.endsWith("/")) {
//       linkPath = linkPath.slice(0, -1);
//     }

//     if (pathName === linkPath) {
//       navItem.classList.add("active");
//     } else {
//       navItem.classList.remove("active");
//     }
//   });
// };

const showModal = () => {
  Fancybox.show([
    {
      src: "#dialog-content",
      type: "inline",
    },
  ]);
};

document.querySelectorAll(".trigger").forEach((button) => {
  button.addEventListener("click", showModal);
});

// setTimeout(showModal, 5000);

document.addEventListener("DOMContentLoaded", function () {
  Fancybox.bind("[data-fancybox]", {
    // Your options here, if any
  });
});














particlesJS("particles-js", {"particles":{"number":{"value":80,"density":{"enable":true,"value_area":800}},"color":{"value":"#ffffff"},"shape":{"type":"circle","stroke":{"width":0,"color":"#000000"},"polygon":{"nb_sides":5},"image":{"src":"img/github.svg","width":100,"height":100}},"opacity":{"value":0.5,"random":false,"anim":{"enable":false,"speed":1,"opacity_min":0.1,"sync":false}},"size":{"value":3,"random":true,"anim":{"enable":false,"speed":40,"size_min":0.1,"sync":false}},"line_linked":{"enable":true,"distance":150,"color":"#ffffff","opacity":0.4,"width":1},"move":{"enable":true,"speed":6,"direction":"none","random":false,"straight":false,"out_mode":"out","bounce":false,"attract":{"enable":false,"rotateX":600,"rotateY":1200}}},"interactivity":{"detect_on":"canvas","events":{"onhover":{"enable":true,"mode":"repulse"},"onclick":{"enable":true,"mode":"push"},"resize":true},"modes":{"grab":{"distance":400,"line_linked":{"opacity":1}},"bubble":{"distance":400,"size":40,"duration":2,"opacity":8,"speed":3},"repulse":{"distance":200,"duration":0.4},"push":{"particles_nb":4},"remove":{"particles_nb":2}}},"retina_detect":true});var count_particles, stats, update; stats = new Stats; stats.setMode(0); stats.domElement.style.position = 'absolute'; stats.domElement.style.left = '0px'; stats.domElement.style.top = '0px'; document.body.appendChild(stats.domElement); count_particles = document.querySelector('.js-count-particles'); update = function() { stats.begin(); stats.end(); if (window.pJSDom[0].pJS.particles && window.pJSDom[0].pJS.particles.array) { count_particles.innerText = window.pJSDom[0].pJS.particles.array.length; } requestAnimationFrame(update); }; requestAnimationFrame(update);;


   var swiper = new Swiper(".mySwiper", {
      slidesPerView: "auto",
      centeredSlides: true,
      spaceBetween: 30,
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
    });