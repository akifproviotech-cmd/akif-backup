<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | Brand</title>
    <?php include "../includes/meta.php" ?>
</head>

<body>
    <?php include "../includes/header.php" ?>

    <section class="hero-section about-hero">
        <div class="container">
            <div class="row  align-items-center position-relative z-3 text-white row-gap-3 text-lg-start text-center">
                <div class="col-lg-6">
                    <h2 class="fw-bold mb-3">Contact Us
                    </h2>

                </div>
            </div>
        </div>
    </section>

    <section class="contact-box">
        
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <ul class="contact-info">
                        <li>
                            <a class="info-link" href="#address"><i class="fa-solid fa-location-dot"></i>Location</a>
                        </li>
                        <li>
                            <a class="info-link" href="#phone"><i class="fa-solid fa-phone"></i>+1234567890</a>
                        </li>
                        <li>
                            <a class="info-link" href="#email"><i class="fa-solid fa-envelope"></i>info@abc.com</a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-6">

                <h3 class="mb-3">Lets get in touch with us</h3>

                <?php include "../includes/form.php" ?>

                </div>
            </div>
        </div>
    </section>

    <?php include "../includes/modal.php" ?>
    <?php include "../includes/footer.php" ?>
    <?php include "../includes/scripts.php" ?>
</body>

</html>