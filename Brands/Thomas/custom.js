document.addEventListener('DOMContentLoaded', function() {
        new Swiper(".books-3-view-slider", {
            loop: true,
            spaceBetween: 30, // Cards ke darmiyan gap
            autoplay: { delay: 3000 },
            
            // Responsive Breakpoints
            breakpoints: {
                // Jab screen 320px ho (Mobile)
                320: {
                    slidesPerView: 1,
                },
                // Jab screen 768px ho (Tablet)
                768: {
                    slidesPerView: 2,
                },
                // Jab screen 1024px ho (Desktop) - Yahan 3 cards ayenge
                1024: {
                    slidesPerView: 3,
                }
            },
            
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
        });
    });