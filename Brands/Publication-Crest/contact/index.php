<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brand | Contact us</title>
    <?php include "../includes/meta.php" ?>
</head>

<body>
    <?php include "../includes/header.php" ?>

    <section class="hero-section py-5 contact-hero">
        <div class="row align-items-center justify-content-end">
            <div class="col-lg-12 text-center">
                <h1 class="fw-bold mb-5">Where Ideas Meet Excellence</h1 class="fw-bold">
            </div>
            <div class="col-lg-4">
                <div class="contact-info p-5">
                    <h1 class="fw-bold mb-4">Contact Info</h1>
                    <ul class="p-0 d-flex flex-column gap-3">
                        <li>
                            <a href="tel:+1234567890" class="contact-link"><i class="bx bx-phone-call"></i><span>+1-(234)-567-890</span></a>
                        </li>
                        <li>
                            <a href="mailto:info@abc.com" class="contact-link"><i class="bx bxs-envelope"></i><span>info@abc.com</span></a>
                        </li>
                        <li>
                            <a href="#address" class="contact-link"><i class="bx bxs-map"></i><span>168 W 46th St New York, NY 10036, USA</span></a>
                        </li>
                    </ul>
                    
                </div>
            </div>
            <div class="col-lg-6">
                <div class="contact-form">
                    <h1 class="fw-bold mb-4">Contact Us Now</h1>
                    <?php include "../includes/form.php" ?>
                    <p class="mt-3 text-white">By providing a telephone number and submitting this form you are consenting to be contacted by
                        SMS text message. Message & data rates may apply. Message frequency may vary. Reply Help for
                        more information. You can reply STOP to opt-out of further messaging. You may review our <a href="" class="text-primary" >Privacy
                        Policy</a> for complete details.</p>
                </div>
            </div>
        </div>
    </section>

    <?php include "../includes/footer.php" ?>
    <?php include "../includes/scripts.php" ?>
</body>

</html>