<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Editing | America Publishing House</title>
    <?php include "../includes/meta.php" ?>
</head>

<body>
    <?php include "../includes/header.php" ?>

    <section class="hero-section service-hero">
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div class="col-lg-6">
                    <h1 class="mb-3">CONNECT WITH PUBLISHING EXPERTS NOW!</h1>
                    <p class="mb-4">American Publishing House brings expert insights to kickstart your publishing
                        journey. Reach
                        out to us today!</p>

                    <h4 class="fw-bold mb-3">OUR CREDIBILITY</h4>

                    <div class="d-flex row-gap-3 column-gap-3 align-items-center">
                        <div class="h-100">
                            <img src="/assets/images/s1.webp" class="img-fluid" alt="">
                        </div>
                        <div class="h-100">
                            <img src="/assets/images/s2.webp" class="img-fluid" alt="">
                        </div>
                        <div class="h-100">
                            <img src="/assets/images/s3.webp" class="img-fluid" alt="">
                        </div>
                        <div class="h-100">
                            <img src="/assets/images/s4.webp" class="img-fluid" alt="">
                        </div>
                    </div>
                </div>

                <div class="col-xxl-6 col-lg-5">
                    <div class="form-box">
                        <h3 class="fw-bold">Avail Discount</h3>
                        <p>Exclusive Offer: Expert Book Publishing at 50% Off –
                            Your Story Deserves to be Heard!</p>
                        <?php include "../includes/form.php" ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-section">
        <div class="contact-container">
            <!-- Left Side: Contact Info -->
            <div class="contact-info">
                <h2>CONTACT INFO</h2>

                <div class="info-item">
                    <strong>CANADA ADDRESS:</strong>
                    <p>R-10225 Yonge St, Suite #250,<br> Richmond Hill, ON L4C 3B2</p>
                </div>

                <div class="info-item">
                    <strong>USA ADDRESS:</strong>
                    <p>211 E 43rd St, 7th Floor, Suite<br> #424, New York City, NY 10017</p>
                </div>

                <div class="info-item">
                    <strong>PHONE NO:</strong>
                    <p>Sales: (888) 786-7135<br> Support: (866) 841-7469</p>
                </div>

                <div class="info-item">
                    <strong>EMAIL ADDRESS:</strong>
                    <p>support@pinebookpublishing.com</p>
                </div>
            </div>

            <!-- Right Side: Contact Form -->
            <div class="contact-form-container">
                <h2>LET'S PUBLISH YOUR FIRST BOOK!</h2>
                <p>Make your dream book a literary success with our dedicated publishing assistance. Initiate the
                    process with this form:</p>

                <form>
                    <div class="form-row">
                        <input type="text" placeholder="Enter your Name" required>
                        <input type="tel" placeholder="Enter your Number" required>
                    </div>
                    <input type="email" placeholder="Enter your Email" required>
                    <textarea placeholder="Enter your Message" rows="4"></textarea>

                    <div class="checkbox-container">
                        <input type="checkbox" id="terms" required>
                        <label for="terms">
                            By checking this box, I consent to received text messages related to Follow Up Messages and
                            Appointment Reminders... <a href="#">PRIVACY POLICY</a> and <a href="#">TERMS AND
                                CONDITIONS</a>.
                        </label>
                    </div>

                    <button type="submit" class="submit-btn">SUBMIT</button>
                </form>
            </div>
        </div>
    </section>

    <?php include "../includes/brand.php" ?>

    <?php include "../includes/footer.php" ?>
    <?php include "../includes/modal.php" ?>
    <?php include "../includes/scripts.php" ?>
</body>

</html>