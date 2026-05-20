<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Signatture Book Publishing</title>
    <link rel="preload" as="image" href="/assets/images/contact-banner.webp" fetchpriority="high">
    <?php include "../includes/meta.php" ?>
</head>

<body>
    <?php include "../includes/header.php" ?>
    <?php include "../includes/sticky.php" ?>
    <?php include "../includes/float.php" ?>


    <section class="hero-section contact-hero">
        <div class="container">
            <div class="row justify-content-between align-items-center gap-4">
                <div class="col-lg-6">
                    <div>
                        <h1 class="mb-2">Contact Us</h1>
                        <p>
                            If you have any questions or need assistance, our team is here to help. We focus on
                            delivering high-
                            quality, original work with quick responses and supportive guidance to ensure a smooth
                            experience.
                        </p>

                        <div class="btns">
                            <a href="tel:+13462998632" class="btn btn-secondary">Call Now</a>
                            <a href="javascript:;" data-fancybox data-src="#dialog-content" class="btn btn-primary">Get
                                Free Consultation</a>
                        </div>
                    </div>
                </div>



                <div class="col-xl-4 col-lg-5">
                    <div class="hero-form">
                        <div class="d-flex align-items-center gap-3">
                            <div class="mb-2">
                                <img src="/assets/images/off.webp" fetchpriority="high" class="img-fluid" alt="">
                            </div>
                            <div class="">
                                <p class="mb-2">Fill Out This Brief Form To Get Your</p>
                                <h4 class="fw-bold">Discount Reseved</h4>
                            </div>
                        </div>
                        <?php include "../includes/form.php" ?>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <?php include "../includes/brand.php" ?>


    <section class="address-section">

        <div class="container">
            <div class="row justify-content-center">

                <div class="col-12">
                    <div class="header-top">
                        <span class="line"></span>
                        <p>Get to know more about our services!</p>
                        <span class="line"></span>
                    </div>

                    <h1 class="main-title">Get In Touch With Our Team</h1>
                    <p class="sub-text">Have questions? Our support team is here to help.</p>
                </div>


                <div class="col-lg-6 mb-4">
                    <div class="info-item">
                        <i class="fas fa-phone-alt icon"></i>
                        <div class="text-content">
                            <span class="label">Call Us:</span>
                            <span class="value">+1 (346) 299-8632</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="info-item">
                        <i class="far fa-envelope icon"></i>
                        <div class="text-content">
                            <span class="label">Email Us:</span>
                            <span class="value">info@signaturebookpublishing.com</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt icon"></i>
                        <div class="text-content">
                            <span class="label">Address:</span>
                            <span class="value">580 California Street, 12th &amp; 16th Floors, San Francisco,
                                California, 94104, United States of
                                America</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt icon"></i>
                        <div class="text-content">
                            <span class="label">Address:</span>
                            <span class="value">16 Dovehaven Ct, North York, ON M3N 2G6, Canada</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>



    <?php include "../includes/contact.php" ?>




    <?php include "../includes/footer.php" ?>
    <?php include "../includes/modal.php" ?>
    <?php include "../includes/scripts.php" ?>
</body>

</html>