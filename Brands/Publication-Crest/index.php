<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Brand</title>
    <?php include 'includes/meta.php'; ?>

</head>

<body>
    <div class="nav-white">
        <?php include 'includes/header.php'; ?>
    </div>

    <section id="hero" class="hero section accent-background" style="position: relative; overflow: hidden;">
        <video autoplay muted loop
            style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; z-index: -1;">
            <source src="/assets/images/banner.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="container" style="position: relative; z-index: 1;">
            <div
                class="row gy-4 align-items-center text-lg-start text-center justify-content-lg-between justify-content-center">
                <div class="col-lg-6 d-flex flex-column justify-content-center">
                    <h3>Every Author Deserves More Than a <br>Publisher</h3>
                    <h1>You Deserve a Team behind <br>You</h1>
                    <p>At Publication Crest, we believe publishing is more than a process, it's a partnership. From the
                        very first page of your draft to the moment your book reaches readers, we're with you every step
                        of the way. Whether you're taking your first leap as an author or fine-tuning your latest
                        manuscript, our team is dedicated to making your work shine. With expert editing, captivating
                        cover design, and a commitment to top-tier publishing standards, we help transform ideas into
                        books that truly stand out.</p>
                    <p>Your story has a place in the world, let's create a book that ensures it's seen, heard, and
                        remembered.</p>
                    <div
                        class="hero-btns d-flex align-items-center mt-4 justify-content-lg-start justify-content-center">
                        <a class="btn-primary" href="javascript:;" data-fancybox data-src="#dialog-content">
                            <i class="btn-curve"></i>
                            <span class="btn-title">Discover More</span>
                        </a>
                        <a href="tel:+1 (877)-396-4657" class="call-btn"><span><i class="bx bx-phone-call"></i></span>
                            <div class="num-btn">
                                <h3>call now</h3>
                                <p>+1 (877)-396-4657</p>
                            </div>
                        </a>
                    </div>

                </div>
                <div class="col-xl-4 col-lg-6 col-md-8 col-sm-10 col-12">
                    <div class="form-box d-inline-block">
                        <?php include 'includes/form.php'; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="wider-audience section">
        <div class="container">
            <div class="row row-gap-3 text-lg-start text-center">
                <div class="col-lg-6 col-lg-5">
                    <div class="wider-image">
                        <img src="/assets/images/girl.jpg" alt="img" class="img-fluid rounded">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="wider-content">
                        <h3>You’re Ideas, Our Expertise, Let’s Write Something Unforgettable</h3>
                        <p>Every brilliant piece begins with an engaging concept, and we are here to assist you in
                            turning that concept into something that is truly noteworthy. For authors who seek more than
                            mere words on a paper, Publication Crest offers book writing services. Our experienced
                            editors and writers work alongside you to bring your distinctive style to life, whether
                            you're building from scratch or need assistance refining your manuscript. To ensure that
                            your narrative relates to, attracts, and sticks with your readers long after the last page,
                            we listen, provide direction, and work collaboratively. Collectively, let's write something
                            incredible.</p>
                        <a class="btn-primary" href="javascript:;" data-fancybox data-src="#dialog-content">
                            <i class="btn-curve"></i>
                            <span class="btn-title">Get Started</span>
                        </a>
                    </div>
                </div>
            </div>
    </section>




    <section class="pc-service-slider">
        <div class="container">
            <div class="row align-items-center flex-lg-row flex-column-reverse text-lg-start text-center">
                <div class="col-md-6">
                    <div class="pc-service-cont">
                        <h3>Personalized Support to Bring Out the Best in Your Story</h3>
                        <p>Since not all narratives are alike, your book must be written with that in mind. We at
                            Publication Crest don't believe on cookie cutter solutions. We take the time to gain insight
                            about your goals, style, and vision before creating a customized strategy to make your book
                            a reality. We are here to make the process feel easy and personal, whether you require
                            complete writing assistance or assistance refining your concepts.</p>
                        <a href="javascript:;" class="btn-primary popup_open">get started</a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div>
                        <div class="swiper serviceSwiper">
                            <div class="swiper-wrapper">

                                <!-- Slide 1 -->
                                <div class="swiper-slide">
                                    <div class="pc-image-circle">
                                        <img src="/assets/images/book-publishing.webp" alt="">
                                    </div>
                                    <div class="pc-text-content text-center mt-4">
                                        <h2 class="pc-title">Ghostwriting</h2>
                                        <p class="pc-desc">
                                            Through our expert ghostwriters, who compose engaging, publish-ready pieces
                                            that sound just like you and you can bring your creative concepts to life.
                                        </p>
                                    </div>
                                </div>

                                <!-- Slide 2 -->
                                <div class="swiper-slide">

                                    <div class="pc-image-circle">
                                        <img src="/assets/images/book-publishing.webp" alt="">
                                    </div>
                                    <div class="pc-text-content text-center mt-4">
                                        <h2 class="pc-title">Book Editing / Formatting</h2>
                                        <p class="pc-desc">
                                            Polish your manuscript with professional editing and formatting that
                                            enhances clarity, flow,
                                            and readability—ready for print or digital release.
                                        </p>
                                    </div>

                                </div>
                            </div>

                            <!-- Custom Up/Down Arrows -->
                            <div class="pc-nav-up"><i class="bx bx-chevron-up"></i></div>
                            <div class="pc-nav-down"><i class="bx bx-chevron-down"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <section class="cta-writing section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10 text-center">
                    <div class="cta-writing-content">
                        <h3>Your narrative matters, and it deserves to be shared. Let’s bring it to life.</h3>
                        <p>Don't wait for another moment to turn your work into an incredible work of art. Start the
                            process quickly and experience as your manuscript influences readers globally.</p>
                        <div class="cta-writing-contact mt-4">
                            <a href="tel:+1 (877)-396-4657" class="btn-primary number">+1 (877)-396-4657<i
                                    class="bx bx-phone-call"></i></a>
                            <a href="javascript:;" class="btn-primary popup_open">Let’s Do This</a>
                            <a href="javascript:;" class="btn-primary open-chat"><i
                                    class="bx bx-message-rounded-dots"></i> Brainstorm with Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <section class="pc-how-it-works section">
        <div class="container">
            <h2 class="pc-title-center">How Publication Crest Works</h2>
            <p class="pc-subtitle-center">
                At Publication Crest, we make the publishing journey smooth, collaborative,
                and tailored just for you. Here’s how we turn your idea into a beautifully published book
            </p>

            <div class="pc-steps-wrapper">

                <!-- Step 1 -->
                <div class="pc-step-row">
                    <div class="pc-step-box box-1">
                        <h3>Manuscript Submission</h3>
                        <p>
                            Submitting your manuscript is the first exciting step. Whether it’s a rough draft or a
                            polished piece, we’ll review it carefully, understand your goals, and recommend the best
                            publishing path. You stay in control, while we offer expert guidance to shape your story
                            into a market ready book worth sharing with the world.
                        </p>
                        <div class="pc-step-number-wrap">
                            <span class="pc-step-number">01</span>
                        </div>
                    </div>


                </div>

                <!-- Step 2 -->
                <div class="pc-step-row">
                    <div class="pc-step-box box-2">
                        <h3>Editing and Proofreading</h3>
                        <p>
                            Great books demand great editing. Our experienced editors dive deep into your manuscript to
                            refine structure, clarity, tone, and grammar. We polish every word without losing your voice
                            ensuring your final draft is clean, compelling, and professional. With our thorough
                            proofreading, you can publish with confidence knowing your work is its absolute best.
                        </p>
                        <div class="pc-step-number-wrap">
                            <span class="pc-step-number">02</span>
                        </div>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="pc-step-row">
                    <div class="pc-step-box box-3">
                        <h3>Book Design and Formatting</h3>
                        <p>
                            Your book deserves to look as good as it reads. From stunning covers to professional
                            interior layouts, our design team creates visuals that reflect your story and captivate
                            readers. We tailor formatting for both print and digital platforms, making sure your book
                            feels polished, credible, and easy to enjoy cover to cover.
                        </p>
                        <div class="pc-step-number-wrap">
                            <span class="pc-step-number">03</span>
                        </div>
                    </div>
                </div>
                <!-- Step 4 -->
                <div class="pc-step-row">
                    <div class="pc-step-box box-4">
                        <h3>Distribution and Marketing</h3>
                        <p>Publishing is just the beginning. We help you get your book into the hands of readers with
                            targeted distribution and smart marketing. From Amazon to indie bookstores, and book launch
                            strategies to social buzz, we make sure your book gets seen, shared, and celebrated. Your
                            words deserve a wide, eager audience.
                        </p>
                        <div class="pc-step-number-wrap">
                            <span class="pc-step-number">04</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side Decorative Images -->
            <div class="pc-right-images">
                <img class="pc-typewriter" src="typewriter.png" alt="">
                <img class="pc-book" src="book.png" alt="">
            </div>

        </div>
    </section>



    <style>
        .pc-header {
            position: absolute;
            width: 100%;
            z-index: 9999;
        }
    </style>

    <?php include './includes/faq.php'; ?>
    <?php include './includes/modal.php'; ?>
    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/scripts.php'; ?>

</body>

</html>