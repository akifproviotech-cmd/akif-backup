const nav = document.querySelector(".navbar");

window.addEventListener("scroll", (e) => {
  if (window.scrollY > 100) {
    nav.classList.add("scrolled");
  } else {
    nav.style.animation = "navChange";
    nav.classList.remove("scrolled");
  }
});

if (document.querySelector(".serviceSwiper")) {
  var portfolioSlider = new Swiper(".serviceSwiper", {
    spaceBetween: 50,
    direction: "horizontal",
    autoplay: {
      delay: 3000,
      disableOnInteraction: false,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      320: { slidesPerView: 1 },
      576: { slidesPerView: 2 },
      768: { slidesPerView: 2 },
      992: { slidesPerView: 3 },
      1200: { slidesPerView: 3 },
    },
  });
}

if (document.querySelector(".portSwiper")) {
  var portfolioSlider = new Swiper(".portSwiper", {
    spaceBetween: 10,
    direction: "horizontal",
    autoplay: {
      delay: 2000,
      disableOnInteraction: false,
    },
    loop: true,

    breakpoints: {
      320: { slidesPerView: 3, spaceBetween: 10 },
      576: { slidesPerView: 3, spaceBetween: 20 },
      768: { slidesPerView: 4, spaceBetween: 30 },
      992: { slidesPerView: 4, spaceBetween: 10 },
      1200: { slidesPerView: 4, spaceBetween: 50 },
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
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      320: { slidesPerView: 3 },
      576: { slidesPerView: 3 },
      768: { slidesPerView: 4 },
      992: { slidesPerView: 5 },
      1200: { slidesPerView: 5 },
    },
  });
}

if (document.querySelector(".contactSwiper")) {
  var portfolioSlider = new Swiper(".contactSwiper", {
    spaceBetween: 50,
    direction: "horizontal",
    autoplay: {
      delay: 3000,
      disableOnInteraction: false,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      320: { slidesPerView: 3 },
      576: { slidesPerView: 3 },
      768: { slidesPerView: 4 },
      992: { slidesPerView: 5 },
      1200: { slidesPerView: 5 },
    },
  });
}

if (document.querySelector(".awardSwiper")) {
  var portfolioSlider = new Swiper(".awardSwiper", {
    spaceBetween: 50,
    direction: "horizontal",
    autoplay: {
      delay: 3000,
      disableOnInteraction: false,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      320: { slidesPerView: 3 },
      576: { slidesPerView: 4 },
      768: { slidesPerView: 5 },
      992: { slidesPerView: 5 },
      1200: { slidesPerView: 6 },
    },
  });
}

if (document.querySelector(".reviewSwiper")) {
  var portfolioSlider = new Swiper(".reviewSwiper", {
    spaceBetween: 50,
    direction: "horizontal",
    autoplay: {
      delay: 3000,
      disableOnInteraction: false,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      320: { slidesPerView: 1 },
      576: { slidesPerView: 1 },
      768: { slidesPerView: 2 },
      992: { slidesPerView: 2 },
      1200: { slidesPerView: 3 },
    },
  });
}

if (document.querySelector(".genreSwiper")) {
  var portfolioSlider = new Swiper(".genreSwiper", {
    autoplay: {
      delay: 1000,
      pauseOnMouseEnter: true,
    },
    loop: true,
    spaceBetween: 10,
    direction: "horizontal",
    breakpoints: {
      320: { slidesPerView: 3, spaceBetween: 0 },
      436: { slidesPerView: 4, spaceBetween: 0 },
      576: { slidesPerView: 4 },
      768: { slidesPerView: 5 },
      992: { slidesPerView: 8, spaceBetween: 10 },
      1200: { slidesPerView: 9, spaceBetween: 10 },
      1400: { slidesPerView: 9, spaceBetween: 0 },
    },
  });
}

if (document.querySelector(".genre2Swiper")) {
  var portfolioSlider = new Swiper(".genre2Swiper", {
    autoplay: {
      delay: 1000,
      pauseOnMouseEnter: true,
    },
    loop: true,
    spaceBetween: 10,
    direction: "horizontal",
    breakpoints: {
      320: { slidesPerView: 2, spaceBetween: 0 },
      436: { slidesPerView: 2, spaceBetween: 0 },
      576: { slidesPerView: 3 },
      768: { slidesPerView: 3 },
      992: { slidesPerView: 4, spaceBetween: 10 },
      1200: { slidesPerView: 4, spaceBetween: 10 },
      1400: { slidesPerView: 4, spaceBetween: 10 },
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
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      320: { slidesPerView: 1 },
      576: { slidesPerView: 1 },
      768: { slidesPerView: 1 },
      992: { slidesPerView: 2 },
      1200: { slidesPerView: 2 },
    },
  });
}

if (document.querySelector(".servicesSwiper")) {
  var portfolioSlider = new Swiper(".servicesSwiper", {
    spaceBetween: 50,
    direction: "horizontal",
    autoplay: {
      delay: 2000,
      pauseOnMouseEnter: true,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
    breakpoints: {
      320: { slidesPerView: 1 },
      576: { slidesPerView: 2 },
      768: { slidesPerView: 2 },
      992: { slidesPerView: 3 },
      1200: { slidesPerView: 4 },
    },
  });
}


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



document.addEventListener("DOMContentLoaded", function () {
  Fancybox.bind("[data-fancybox]", {

  });
});


const pathNames = {
  home: "Home",
  products: "Products",
  electronics: "Electronics",
  about: "About Us",
  blog: "Blog",
  
};

function formatPathSegment(segment) {
  if (pathNames[segment.toLowerCase()]) {
    return pathNames[segment.toLowerCase()];
  }

  return segment
    .replace(/[-_]/g, " ")
    .split(" ")
    .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
    .join(" ");
}

function generateBreadcrumb() {
  const breadcrumbContainer = document.getElementById("breadcrumb");
  if (!breadcrumbContainer) return;

  let path = window.location.pathname;

  if(path === "/") {
    const breadsect = document.querySelector(".breadcrumb-section");
    breadsect.style.display = "none"
  }

  path = path.replace(/^\/|\/$/g, "");

  const segments = path ? path.split("/").filter((seg) => seg.length > 0) : [];

  breadcrumbContainer.innerHTML = "";

  // Home link
  const homeItem = createBreadcrumbItem("Home", "/", false);
  breadcrumbContainer.appendChild(homeItem);

  let currentPath = "";

  segments.forEach((segment, index) => {
    const separator = document.createElement("span");
    separator.className = "breadcrumb-separator";
    separator.textContent = "›";
    breadcrumbContainer.appendChild(separator);

    currentPath += "/" + segment;
    const isLast = index === segments.length - 1;
    const title = formatPathSegment(segment);

    const item = createBreadcrumbItem(title, currentPath, isLast);
    breadcrumbContainer.appendChild(item);
  });
}

function createBreadcrumbItem(title, href, isActive) {
  const item = document.createElement("div");
  item.className = "breadcrumb-item" + (isActive ? " active" : "");
  if (isActive) {
    item.textContent = title;
    item.setAttribute("aria-current", "page");
  } else {
    const link = document.createElement("a");
    link.href = href;
    link.textContent = title;
    item.appendChild(link);
  }

  return item;
}


generateBreadcrumb();


window.addEventListener("popstate", generateBreadcrumb);
