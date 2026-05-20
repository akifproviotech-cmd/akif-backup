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


if (document.querySelector(".testSwiper")) {
  var portfolioSlider = new Swiper(".testSwiper", {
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
      768: { slidesPerView: 1 },
      992: { slidesPerView: 1 },
      1200: { slidesPerView: 1 },
    },
    navigation: {
        nextEl: ".test-next",
        prevEl: ".test-prev",
      },
  });
}


if (document.querySelector(".brandSwiper")) {
  var portfolioSlider = new Swiper(".brandSwiper", {
    spaceBetween: 50,
    direction: "horizontal",
    autoplay: {
      delay: 3000,
      disableOnInteraction: false,
    },
    loop: true,
    breakpoints: {
      320: { slidesPerView: 2 },
      576: { slidesPerView: 2 },
      768: { slidesPerView: 2 },
      992: { slidesPerView: 3 },
      1200: { slidesPerView: 4 },
    },
  });
}


if (document.querySelector(".portSwiper")) {
  var portfolioSlider = new Swiper(".portSwiper", {
    spaceBetween: 50,
    direction: "horizontal",
    autoplay: {
      delay: 3000,
      disableOnInteraction: false,
    },
    loop: true,
    breakpoints: {
      320: { slidesPerView: 1 },
      576: { slidesPerView: 2 },
      768: { slidesPerView: 3 },
      992: { slidesPerView: 4 },
      1200: { slidesPerView: 5 },
    },
  });
}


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


const counters = document.querySelectorAll(".counter");
const duration = 2000;

counters &&
  counters.forEach((counter) => {
    const target = +counter.getAttribute("data-target");
    let count = 0;
    const increment = target / (duration / 10);

    const updateCount = () => {
      count += increment;
      if (count < target) {
        counter.innerText = Math.floor(count);
        setTimeout(updateCount, 10);
      } else {
        counter.innerText = target;
      }
    };
    updateCount();
  });


// FUNCTIONALITY FOR SERVICE BOX

document.addEventListener('DOMContentLoaded', () => {
    // 1. Get the main banner element and the initial image URL
    const mainBanner = document.getElementById('main-service-banner');
    const initialImageUrl = mainBanner.querySelector('img').getAttribute('src');

    // Set the initial background image using CSS
    mainBanner.style.backgroundImage = `url('${initialImageUrl}')`;

    // 2. Get all service items to attach event listeners
    const serviceItems = document.querySelectorAll('.service-item');

    serviceItems.forEach(item => {
        // Find the image URL to use for the hover effect
        const hoverImageElement = item.querySelector('.hover-img');
        // Read the URL from the custom data attribute
        const hoverImageUrl = hoverImageElement ? hoverImageElement.getAttribute('data-bg') : null;

        if (hoverImageUrl) {
            // Mouse Enter (Hover ON)
            item.addEventListener('mouseenter', () => {
                // Change the main banner background image to the service box image
                mainBanner.style.backgroundImage = `url('${hoverImageUrl}')`;
            });

            // Mouse Leave (Hover OFF)
            item.addEventListener('mouseleave', () => {
                // Revert to the original background image
                mainBanner.style.backgroundImage = `url('${initialImageUrl}')`;
            });
        }
    });
});