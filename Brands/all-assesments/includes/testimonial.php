<style>
  :root {
    --primary: #D00000;
    --primary-dark: #A50000;
    --primary-light: #FF2020;
    --primary-bg: rgba(208, 0, 0, 0.06);
    --white: #FFFFFF;
    --offwhite: #FFF8F8;
    --surface: #F4F4F6;
    --text: #1C1C2E;
    --muted: #6B7280;
    --star: #D00000;
    --border: #E5E7EB;

    --font-display: 'Playfair Display', Georgia, serif;
    --font-body: 'DM Sans', sans-serif;

    --radius: 14px;
    --shadow: 0 4px 32px rgba(0, 0, 0, 0.08);
    --transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
  }



  .testimonials-section {
    width: 100%;
    max-width: 860px;
  }

  .section-label {
    font-family: var(--font-display);
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2.5px;
    color: var(--primary);
    margin-bottom: 0.4rem;
  }

  .section-title {
    font-family: var(--font-display);
    font-size: clamp(1.6rem, 4vw, 2.2rem);
    font-weight: 900;
    color: var(--text);
    margin-bottom: 2.25rem;
    line-height: 1.2;
  }

  .section-title span {
    color: var(--primary);
  }


  .swiper {
    width: 100%;
    padding-bottom: 0.5rem !important;
    overflow: visible !important;
  }



  .testimonial-card {
    background: var(--white);
    border-radius: var(--radius);
    padding: 2rem 2rem 2.25rem;
    box-shadow: var(--shadow);
    border: 1px solid var(--border);
    position: relative;
    overflow: hidden;
    transition: transform var(--transition), box-shadow var(--transition);
    height: auto;
    min-height: 280px;
    display: flex;
    flex-direction: column;
  }

  .testimonial-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 48px rgba(208, 0, 0, 0.1);
  }

  /* Top-left red accent bar */
  .testimonial-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-light), var(--primary), var(--primary-dark));
  }

  /* Quote decoration */
  .quote-mark {
    position: absolute;
    top: 1.25rem;
    right: 1.5rem;
    font-size: 5rem;
    line-height: 1;
    color: rgba(208, 0, 0, 0.06);
    font-family: Georgia, serif;
    font-weight: 900;
    pointer-events: none;
    user-select: none;
  }

  /* ---- Card Header ---- */
  .card-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.25rem;
  }

  .avatar {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background: #E5E7EB;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    overflow: hidden;
    border: 2.5px solid var(--border);
  }

  .avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .avatar-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #c9cdd4, #9ca3af);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 1.3rem;
  }

  .author-info {}

  .author-name {
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--text);
    letter-spacing: 0.3px;
    text-transform: uppercase;
  }

  .author-subject {
    font-size: 0.8rem;
    color: var(--muted);
    margin-top: 1px;
  }

  /* ---- Stars + Date row ---- */
  .card-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 0.85rem;
    flex-wrap: wrap;
    gap: 0.5rem;
  }

  .stars {
    display: flex;
    gap: 3px;
  }

  .stars i {
    font-size: 0.95rem;
    color: var(--star);
  }

  .stars i.half {
    opacity: 0.45;
  }

  .review-date {
    font-size: 0.8rem;
    color: var(--muted);
    font-weight: 400;
  }

  /* ---- Card Body ---- */
  .review-title {
    font-size: 1.05rem;
    font-weight: 600;
    color: var(--text);
    margin-bottom: 0.6rem;
    line-height: 1.35;
  }

  .review-body {
    font-size: 0.9rem;
    color: var(--muted);
    line-height: 1.7;
    flex: 1;
  }

  /* =============================================
       NAVIGATION BUTTONS
    ============================================= */
  .swiper-nav {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-top: 1.75rem;
  }

  .swiper-btn {
    width: 46px;
    height: 46px;
    border: 2px solid var(--primary);
    background: var(--white);
    color: var(--primary);
    border-radius: var(--radius);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 0.9rem;
    transition: background var(--transition), color var(--transition), transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow var(--transition);
    flex-shrink: 0;
  }

  .swiper-btn:hover {
    background: var(--primary);
    color: var(--white);
    transform: scale(1.08);
    box-shadow: 0 4px 18px rgba(208, 0, 0, 0.3);
  }

  .swiper-btn:active {
    transform: scale(0.95);
  }

  .swiper-btn.swiper-button-disabled {
    opacity: 0.35;
    pointer-events: none;
  }

  .swiper-progress {
    flex: 1;
    height: 3px;
    background: var(--border);
    border-radius: 99px;
    overflow: hidden;
    max-width: 160px;
  }

  .swiper-progress-bar {
    height: 100%;
    background: var(--primary);
    border-radius: 99px;
    transition: width 0.4s ease;
  }

  .swiper-counter {
    font-size: 0.82rem;
    color: var(--muted);
    font-weight: 500;
    white-space: nowrap;
  }

  .swiper-counter span {
    color: var(--primary);
    font-weight: 700;
  }

  /* =============================================
       RESPONSIVE
    ============================================= */
  @media (max-width: 600px) {
    .testimonial-card {
      padding: 1.5rem 1.25rem 1.75rem;
      min-height: 240px;
    }

    .section-title {
      margin-bottom: 1.5rem;
    }
  }
</style>


<div class="content-section-grey home-reviews" id="homeTestimonialSection">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8 col-md-offset-2">
        <h2 class="page-title text-center">TRUSTED BY STUDENTS WORLDWIDE</h2>
        <p class="textCommon text-center">We always perform well on platforms that are trusted by our students because
          of the quality,
          reliability, and outcome that we achieve.</p>
      </div>
    </div>


    <!-- Swiper -->
    <div class="swiper testimonials-swiper">
      <div class="swiper-wrapper">

        <!-- Slide 1 -->
        <div class="swiper-slide">
          <div class="testimonial-card">
            <div class="quote-mark">"</div>
            <div class="card-header">
              <div class="avatar">
                <div class="avatar-placeholder"><i class="fa-solid fa-user"></i></div>
              </div>
              <div class="author-info">
                <div class="author-name">ELIAS</div>
              </div>
            </div>
            <div class="card-meta">
              <div class="stars">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
              </div>
              <span class="review-date">March 21, 2023</span>
            </div>
            <h3 class="review-title">They helped me achieve an A on my assignment</h3>
            <p class="review-body">My physics assignment was not going well, and Tutor Bridge was in time. They had a
              very
              professional team that produced quality work and on time. I can strongly suggest their services.</p>
          </div>
        </div>

        <!-- Slide 2 -->
        <div class="swiper-slide">
          <div class="testimonial-card">
            <div class="quote-mark">"</div>
            <div class="card-header">
              <div class="avatar">
                <div class="avatar-placeholder"><i class="fa-solid fa-user"></i></div>
              </div>
              <div class="author-info">
                <div class="author-name">SOPHIA</div>
              </div>
            </div>
            <div class="card-meta">
              <div class="stars">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
              </div>
              <span class="review-date">June 5, 2023</span>
            </div>
            <h3 class="review-title">Outstanding support throughout my dissertation journey</h3>
            <p class="review-body">The editors were very detailed and receptive. They made my draft a professional
              dissertation
              within the shortest time possible. The quality of the final submission and structure impressed
              my supervisor.</p>
          </div>
        </div>

        <!-- Slide 3 -->
        <div class="swiper-slide">
          <div class="testimonial-card">
            <div class="quote-mark">"</div>
            <div class="card-header">
              <div class="avatar">
                <div class="avatar-placeholder"><i class="fa-solid fa-user"></i></div>
              </div>
              <div class="author-info">
                <div class="author-name">MARCUS</div>
              </div>
            </div>
            <div class="card-meta">
              <div class="stars">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star half"></i>
              </div>
              <span class="review-date">August 14, 2023</span>
            </div>
            <h3 class="review-title">Helped me pass a challenging module</h3>
            <p class="review-body">My algorithms coursework had a time constraint and the team provided a well-organized
              solution with coherent explanations. The specialist was well-informed in the topic. Highly
              recommended.</p>
          </div>
        </div>

        <!-- Slide 4 -->
        <div class="swiper-slide">
          <div class="testimonial-card">
            <div class="quote-mark">"</div>
            <div class="card-header">
              <div class="avatar">
                <div class="avatar-placeholder"><i class="fa-solid fa-user"></i></div>
              </div>
              <div class="author-info">
                <div class="author-name">AISHA</div>
              </div>
            </div>
            <div class="card-meta">
              <div class="stars">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
              </div>
              <span class="review-date">November 2, 2023</span>
            </div>
            <h3 class="review-title">Professional, fast, and accurate</h3>
            <p class="review-body">As a nursing student managing multiple deadlines, I needed reliable support. The team
              delivered well-researched, properly referenced work on time. Very professional service.</p>
          </div>
        </div>

      </div><!-- /.swiper-wrapper -->
    </div><!-- /.swiper -->

    <!-- Custom Navigation -->
    <div class="swiper-nav">
      <button class="swiper-btn swiper-btn-prev" aria-label="Previous review">
        <i class="fa-solid fa-arrow-left"></i>
      </button>
      <button class="swiper-btn swiper-btn-next" aria-label="Next review">
        <i class="fa-solid fa-arrow-right"></i>
      </button>
      <div class="swiper-progress">
        <div class="swiper-progress-bar" id="progressBar"></div>
      </div>
      <div class="swiper-counter">
        <span id="currentSlide">1</span> / <span id="totalSlides">5</span>
      </div>
    </div>

  </div>
</div>






<script>
  document.addEventListener('DOMContentLoaded', () => {
    const totalSlides = document.querySelectorAll('.swiper-slide').length;
    const totalSlidesEl = document.getElementById('totalSlides');
    if (totalSlidesEl) totalSlidesEl.textContent = totalSlides;

    const prevBtn = document.querySelector('.swiper-btn-prev');
    const nextBtn = document.querySelector('.swiper-btn-next');
    const progressBar = document.getElementById('progressBar');
    const currentSlideEl = document.getElementById('currentSlide');

    const swiper = new Swiper('.testimonials-swiper', {
      slidesPerView: 1,
      spaceBetween: 24,
      speed: 500,
      grabCursor: true,
      a11y: {
        prevSlideMessage: 'Previous review',
        nextSlideMessage: 'Next review',
      },
      breakpoints: {
        640: { slidesPerView: 1.08 },
        768: { slidesPerView: 1.5 },
        1024: { slidesPerView: 2, spaceBetween: 28 },
      },
      on: {
        slideChange: updateNav,
        init: updateNav,
      }
    });

    if (prevBtn && nextBtn) {
      prevBtn.addEventListener('click', () => swiper.slidePrev());
      nextBtn.addEventListener('click', () => swiper.slideNext());
    }

    function updateNav() {
      // swiper.realIndex is 0-based
      const idx = (this.realIndex !== undefined ? this.realIndex : 0) + 1;
      if (currentSlideEl) currentSlideEl.textContent = idx;

      // Progress bar width
      const pct = (idx / totalSlides) * 100;
      if (progressBar) progressBar.style.width = pct + '%';

      // Disable states
      if (prevBtn) prevBtn.classList.toggle('swiper-button-disabled', this.isBeginning);
      if (nextBtn) nextBtn.classList.toggle('swiper-button-disabled', this.isEnd);
    }
  });
</script>