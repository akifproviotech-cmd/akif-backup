<header>
    <nav data-bs-theme="dark" class="navbar navbar-expand-xl w-full px-3 ">
        <div class="container-fluid ">
            <!-- Logo -->
            <a class="navbar-brand" href="/">
                <img src="/assets/images/logo.png" class="img-fluid" alt="BRAND_LOGO">
            </a>
            <!-- Navbar toggle -->

            <!-- Demo trigger -->
            <div class="demo-area navbar-toggler p-0">

                <button class="sidebar-trigger" data-bs-toggle="offcanvas" data-bs-target="#sidebarDemo">
                    <i class="bi bi-list" style="font-size:18px;"></i>
                </button>
            </div>


            <div class="offcanvas offcanvas-end d-xl-none d-inline-block " tabindex="-1" id="sidebarDemo">

                <!-- Header -->
                <div class="sidebar-header">

                    <button class="btn-close-white" data-bs-dismiss="offcanvas">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <!-- Body -->
                <div class="offcanvas-body ">

                    <!-- Plain link: Home -->
                    <a href="/" class="nav-plain-link active">
                        <i class="bi bi-house-door"></i> Home
                    </a>
                    <a href="/book-writing" class="nav-plain-link active">
                        <i class="bi bi-pencil nav-icon"></i> Writing
                    </a>
                    <a href="/book-publishing" class="nav-plain-link active">
                        <i class="bi bi-book nav-icon"></i> Publishing
                    </a>
                    <a href="/book-marketing" class="nav-plain-link active">
                        <i class="bi bi-megaphone nav-icon"></i> Marketing
                    </a>


                    <!-- Accordion nav -->
                    <div class="accordion accordion-flush" id="sidebarAcc">
                        <!-- Other Services -->
                        <div class="accordion-item" style="border:none;">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#acc-other" aria-expanded="false">
                                <i class="bi bi-grid nav-icon"></i> Other Services
                            </button>
                            <div id="acc-other" class="accordion-collapse collapse" data-bs-parent="#sidebarAcc">
                                <a href="/book-editing-proofreading-services" class="sub-link"><i class="bi bi-dot"></i>
                                    Book
                                    Editing &amp; Proofreading</a>
                                <a href="/book-formatting-services" class="sub-link"><i class="bi bi-dot"></i> Book
                                    Formatting</a>
                                <a href="/book-cover-design" class="sub-link"><i class="bi bi-dot"></i> Book Cover
                                    Design</a>
                            </div>
                        </div>
                    </div>

                    
                    <a href="/about-us" class="nav-plain-link active">
                        <i class="bi bi-info-circle nav-icon"></i> About Us
                    </a>
                    <a href="/contact-us" class="nav-plain-link active">
                        <i class="bi bi-telephone nav-icon"></i> Contact Us
                    </a>


                    <!-- Footer CTA -->
                    <div class="sidebar-footer">
                        <a href="tel:+123456789">
                            <i class="bi bi-telephone"></i> +123456789 · Request Quote
                        </a>
                    </div>

                </div>

            </div>


            <!-- Collapse -->
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <!-- Nav -->
                <div class="navbar-nav mx-lg-auto gap-2">
                    <a class="nav-item nav-link active" href="/">Home</a>
                    <a class="nav-item nav-link" href="/book-writing/">Writing</a>
                    <a class="nav-item nav-link" href="/book-publishing/">Publishing</a>
                    <a class="nav-item nav-link" href="/book-marketing/">Marketing</a>
                    <div class="dropdown">
                        <button class="nav-item nav-link" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Other Services
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/book-editing-proofreading-services">Book Editing &
                                    Proofreading</a></li>
                            <li><a class="dropdown-item" href="/book-formatting-services">Book Formatting</a></li>
                            <li><a class="dropdown-item" href="/book-cover-design">Book Cover Design</a></li>
                        </ul>
                    </div>
                    <a class="nav-item nav-link" href="/about-us/">About</a>
                    <a class="nav-item nav-link" href="/contact-us/">Contact</a>
                </div>
                <!-- Action -->
                <div class="btns">
                    <a href="tel:+123456789" class="link">
                        <i class="fa-solid fa-phone animate__animated animate__tada"></i> +123456789
                    </a>
                    <a href="javascript:;" data-fancybox data-src="#dialog-content" class="btn btn-primary">
                        REQUEST QUOTE <div class="icon"><i class="fa-solid fa-comment"></i></div>
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>





<style>
    :root {
        --brand: #ff9922;
        --brand-dark: #d37f1f;
        --brand-light: #fff;
    }

    /* ── Trigger button ── */
    .sidebar-trigger {
        background: var(--brand);
        border: none;
        color: #fff;
        padding: 10px 18px;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 500;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background 0.18s;
    }

    .sidebar-trigger:hover {
        background: var(--brand-dark);
    }

    /* ── Offcanvas width ── */
    .offcanvas {
        width: 50% !important;
        border-right: none !important;
        background: #fff !important;
    }

    /* ── Header ── */
    .sidebar-header {
        background: var(--brand);
        padding: 18px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .sidebar-header .brand-name {
        color: #fff;
        font-size: 18px;
        font-weight: 600;
        letter-spacing: 0.3px;
    }

    .sidebar-header .btn-close-white {
        background: none;
        border: none;
        color: #fff;
        font-size: 20px;
        cursor: pointer;
        opacity: 0.85;
        line-height: 1;
        padding: 0;
    }

    .sidebar-header .btn-close-white:hover {
        opacity: 1;
    }

    /* ── Body ── */
    .offcanvas-body {
        padding: 0;
        background: #fff;
    }

    /* ── Plain nav links ── */
    .nav-plain-link,
    .offcanvas-body .accordion-button {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px 20px;
        color: #1a1a1a !important;
        font-size: 14.5px !important;
        text-decoration: none;
        border-bottom: 0.5px solid #f0f0f0;
        transition: all 0.15s linear !important;
    }

    .nav-plain-link:hover, .offcanvas .accordion-button:hover {
        border-left: 3px solid var(--brand);
        color: var(--brand);
        background-color: #f8e9d8;
    }

    .nav-plain-link i {
        font-size: 16px;
        color: var(--brand);
        min-width: 18px;
    }

    /* ── Accordion button ── */
    .offcanvas .accordion-button {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px 20px;
        font-size: 14.5px;
        font-weight: 500;
        color: var(--brand);
        background: #fff;
        border: none;
        border-bottom: 0.5px solid #f0f0f0;
        width: 100%;
        text-align: left;
        cursor: pointer;
        transition: background 0.15s, color 0.15s;
        position: relative;
        box-shadow: none !important;
    }

    .accordion-button i.nav-icon {
        font-size: 16px;
        color: var(--brand);
        min-width: 18px;
    }

    .accordion-button::after {
        content: "\F285";
        font-family: "bootstrap-icons";
        font-size: 13px;
        margin-left: auto;
        color: #aaa;
        transition: transform 0.25s;
        background-image: none !important;
    }

    .accordion-button[aria-expanded="true"] {
        background: var(--brand-light);
        color: var(--brand);
    }

    .accordion-button[aria-expanded="true"]::after {
        transform: rotate(90deg);
        color: var(--brand);
    }

    .accordion-button:focus {
        outline: none;
        box-shadow: none;
    }

    .accordion-button:not(.collapsed) {
        background: var(--brand-light);
        color: var(--brand);
        box-shadow: none;
    }

    /* ── Sub-links ── */
    .accordion-collapse {
        background: #f9f9f9;
    }

    .sub-link {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px 10px 44px;
        color: #444;
        font-size: 13.5px;
        text-decoration: none;
        border-bottom: 0.5px solid #f0f0f0;
        transition: background 0.15s, color 0.15s;
    }

    .sub-link:hover {
        background: var(--brand-light);
        color: var(--brand);
    }

    .sub-link i {
        font-size: 13px;
        color: #bbb;
    }

    /* ── Footer CTA ── */
    .sidebar-footer {
        padding: 16px 20px;
        border-top: 0.5px solid #eee;
    }

    .sidebar-footer a {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background: var(--brand);
        color: #fff;
        padding: 10px 16px;
        border-radius: 7px;
        font-size: 13.5px;
        text-decoration: none;
        font-weight: 500;
        transition: background 0.15s;
    }

    .sidebar-footer a:hover {
        background: var(--brand-dark);
    }

    /* ── Demo page ── */
    body {
        background: #f4f6f8;
    }

    .demo-area {
        font-family: sans-serif;
    }

    .demo-label {
        font-size: 13px;
        color: #888;
        margin-bottom: 12px;
    }
</style>