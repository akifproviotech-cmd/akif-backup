<header>
    <nav data-bs-theme="dark" class="navbar navbar-expand-xl w-full px-3 py-0 ">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand" href="/">
                <img src="/assets/images/logo.webp" class="img-fluid" alt="BRAND_LOGO">
            </a>
            <!-- Navbar toggle -->
            <a class="navbar-toggler" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button"
                aria-controls="offcanvasExample">
                <span class="navbar-toggler-icon fa-xl"></span>
            </a>

            <div class="offcanvas offcanvas-end d-xl-none d-flex" tabindex="-1" id="offcanvasExample"
                aria-labelledby="offcanvasExampleLabel">
                <div class="offcanvas-header border-bottom">
                    <h5 class="offcanvas-title fw-bold text-primary" id="offcanvasExampleLabel">Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body p-0">
                    <div class="accordion accordion-flush" id="sidebarAccordion">

                        <div class="accordion-item">
                            <a class="nav-single-link" href="/">
                                <i class="fa-solid fa-house me-2"></i> Home
                            </a>
                        </div>


                        <div class="accordion-item">
                            <a class="nav-single-link" href="/about">
                                <i class="fa-solid fa-user me-2"></i> About
                            </a>
                        </div>

                        <!-- Book Editing Accordion -->
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#editingCollapse" aria-expanded="false"
                                    aria-controls="editingCollapse">
                                    <i class="fa-solid fa-gear me-2"></i> Services
                                </button>
                            </h2>
                            <div id="editingCollapse" class="accordion-collapse collapse"
                                data-bs-parent="#sidebarAccordion">
                                <div class="accordion-body p-0">
                                    <ul class="list-unstyled mb-0">
                                        <li><a class="submenu-link" href="/book-publishing">Book Publishng</a></li>
                                        <li><a class="submenu-link" href="/book-editing">Book Editing</a></li>
                                        <li><a class="submenu-link" href="/proofreading">Proofreading</a></li>
                                        <li><a class="submenu-link" href="/book-formatting">Book Formatting</a></li>
                                        <li><a class="submenu-link" href="/typesetting-layout">Typesetting & Layout</a>
                                        </li>
                                        <li><a class="submenu-link" href="/audiobook">Audio Book</a></li>
                                        <li><a class="submenu-link" href="/print-on-demand">Print On Demand</a></li>
                                        <li><a class="submenu-link" href="/document-processing">Document Processing</a>
                                        </li>
                                        <li><a class="submenu-link" href="/isbn-barcode">ISBN & Barcode</a></li>
                                        <li><a class="submenu-link" href="/merchandising">Merchandising</a></li>
                                        <li><a class="submenu-link" href="/book-marketing">Book Marketing</a></li>
                                        <li><a class="submenu-link" href="/children-book-illustration">Children's Book
                                                Illustration</a></li>
                                        <li><a class="submenu-link" href="/book-illustration-services">Book Illustration
                                                Services</a></li>
                                        <li><a class="submenu-link" href="/book-translation">Book Translation</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>


                        <div class="accordion-item">
                            <a class="nav-single-link" href="/packages">
                                <i class="fa-solid fa-bag-shopping me-2"></i> Packages
                            </a>
                        </div>

                        <div class="accordion-item">
                            <a class="nav-single-link" href="/video-production">
                                <i class="fa-solid fa-file-signature me-2"></i> Portfolio
                            </a>
                        </div>
                        <div class="accordion-item">
                            <a class="nav-single-link" href="/video-production">
                                <i class="fa-solid fa-address-book me-2"></i> Contact
                            </a>
                        </div>


                    </div>
                </div>
            </div>
            <div class="collapse navbar-collapse flex-column align-items-end" id="navbarCollapse">

                <div>
                    <ul class="d-flex p-0 gap-3 top-bar">
                        <li><a href="tel:+123456789" class="nav-link"><i class="fa-solid fa-phone me-2"></i>
                                +123456789</a></li>
                        <li><a href="mailto:info@americapublishinghouse.com" class="nav-link"><i
                                    class="fa-solid fa-envelope me-2"></i>
                                info@americapublishinghouse.com</a></li>
                    </ul>
                </div>
                <!-- Nav -->
                <div class="navbar-nav gap-2">
                    <a class="nav-item nav-link active" href="/">Home</a>
                    <a class="nav-item nav-link" href="/about/">About Us</a>

                    <div class="dropdown">
                        <a class="nav-item nav-link dropdown-toggle" href="/services" aria-expanded="false">
                            Services
                        </a>

                        <div class="dropdown-menu bg-white ">
                            <ul class="p-0">
                                <li><a class="dropdown-item nav-link" href="/Book-publishing">Book Publishing</a></li>
                                <li><a class="dropdown-item nav-link" href="/Book-editing">Book Editing</a></li>
                                <li><a class="dropdown-item nav-link" href="/Proofreading">Proofreading</a></li>
                                <li><a class="dropdown-item nav-link" href="/Book-formatting">Book Formatting</a></li>
                                <li><a class="dropdown-item nav-link" href="/Typesetting-and-layout">Typesetting &
                                        Layout</a></li>
                                <li><a class="dropdown-item nav-link" href="/Audio-book">Audio Book</a></li>
                                <li><a class="dropdown-item nav-link" href="/print-on-demand">Print On Demand</a></li>
                            </ul>
                            <ul class="p-0">
                                <li><a class="dropdown-item nav-link" href="/document-processing">Document
                                        Processing</a></li>
                                <li><a class="dropdown-item nav-link" href="/isbn-and-barcode">ISBN & Barcode</a></li>
                                <li><a class="dropdown-item nav-link" href="#">Merchandising</a></li>
                                <li><a class="dropdown-item nav-link" href="/book-marketing">Book Marketing</a></li>
                                <li><a class="dropdown-item nav-link" href="/childrens-book-illustration">Children's Book
                                        Illustration</a></li>
                                <li><a class="dropdown-item nav-link" href="/book-illustration-services">Book Illustration Services</a></li>
                                <li><a class="dropdown-item nav-link" href="/book-translation">Book Translation</a></li>
                            </ul>
                        </div>
                    </div>


                    <!-- <a class="nav-item nav-link" href="/book-marketing/">Testimonials</a> -->
                    <a class="nav-item nav-link" href="/packages/">Packages</a>
                    <a class="nav-item nav-link" href="/portfolio/">Portfolio</a>
                    <!-- <a class="nav-item nav-link" href="/contact-us/">Blog</a> -->
                    <a class="nav-item nav-link" href="/contact-us/">Contact</a>
                    <div class="d-flex align-items-lg-center mt-3 mt-lg-0">
                        <a href="tel:+123456789" class="btn btn-primary"> Talk to an Expert</a>
                    </div>
                </div>
                <!-- Action -->
            </div>
        </div>
    </nav>
</header>