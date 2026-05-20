<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Signatture Book Publishing</title>
    <?php include "../includes/meta.php" ?>
    <link rel="preload" as="image" href="/assets/images/about-banner.webp" fetchpriority="high">
</head>

<body>
    <?php include "../includes/header.php" ?>
    <?php include "../includes/sticky.php" ?>
    <?php include "../includes/float.php" ?>

    <section class="hero-section about-hero">
        <div class="container">
            <div class="row justify-content-between align-items-center gap-4">
                <div class="col-lg-6">
                    <div>
                        <h1 class="mb-2">About Us
                        </h1>
                        <p>With years of experience, <strong>Signature Book Publishing</strong> provides professional ghostwriting, book
                            publishing, and book editing services that help authors, entrepreneurs, and brands transform
                            their ideas
                            into impactful books.
                        </p>

                        <div class="btns mb-3">
                            <a href="tel:+13462998632" class="btn btn-secondary">Call Now</a>
                            <a href="javascript:;" data-fancybox data-src="#dialog-content" class="btn btn-primary">Get
                                Free Consultation</a>
                        </div>

                        <div class="">
                            <img src="/assets/images/trust-icon.webp" class="img-fluid" alt="trust">
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-5">
                    <div class="hero-form">
                        <div class="d-flex align-items-center gap-3">
                            <div class="mb-2">
                                <img src="/assets/images/off.webp" class="img-fluid" alt="" fetchpriority="high">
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


    <section class="home-about">
        <div class="container">
            <div class="row row-gap-3 align-items-center justify-content-between">
                <div class="col-lg-6">
                    <div>
                        <h2 class="mb-2 fw-bold">Why Authors Choose Us
                        </h2>
                        
                        <p class="mb-3">✔ Experienced publishing professionals
                        </p>

                        <p class="mb-3">✔ Reliable author support
                        </p>

                        <p class="mb-3">✔ High-quality publishing solutions
                        </p>
                        
                        <p class="mb-3">✔ Dedicated guidance for every project
                        </p>

                        <div class="btns">
                            <a href="tel:+13462998632 " class="btn btn-secondary">Call Now</a>
                            <a href="javascript:;" data-fancybox data-src="#dialog-content" class="btn btn-primary">Get
                                Free Consultation</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 col-9">
                    <div>
                        <img src="/assets/images/side-books.webp" class="img-fluid" alt="books-img">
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