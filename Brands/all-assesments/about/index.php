

<!DOCTYPE html>
<html lang="en-US">
<head>
  <meta charset="utf-8">
  <title>About Us | Dissertation Help Centre - Expert Doctoral Support</title>


  <?php include '../includes/meta.php'; ?>
</head>
<body>

<?php include '../includes/header.php'; ?>

<!-- ══════════════════════════════════════════════
     HERO BANNER
══════════════════════════════════════════════ -->
<section class="inner-page-banner about-banner py-5 text-white text-center"
         style="background: linear-gradient(135deg,#1a1a2e 0%,#e44d26 100%); min-height:260px; display:flex; align-items:center;">
  <div class="container">
    <h1 class="fw-bold display-5 mb-2">Empowering Scholars</h1>
    <h2 class="fw-semibold fs-3"><span class="text-warning">Achieve Research Excellence</span></h2>
    <p class="mt-3 opacity-75">Trusted by over 20,000 doctoral candidates across 20+ countries since 2013</p>
  </div>
</section>

<!-- ══════════════════════════════════════════════
     WHO ARE WE
══════════════════════════════════════════════ -->
<section class="py-5 bg-white">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-md-6" data-aos="fade-right">
        <h2 class="fw-bold mb-3">Who Are We?</h2>
        <p class="text-muted">Dissertation Help Centre is the premier provider of specialized academic research support to doctoral and master's candidates globally.
          Since 2013, our center has cultivated a network of highly trained UK, American, and Australian PhD experts dedicated to delivering unparalleled editing, proofreading, and comprehensive dissertation writing services.</p>
        <p class="text-muted">As a global leader in the academic space, we serve scholars in more than 20 countries, driven by a dedicated staff of 2200+ professionals committed to academic excellence.</p>
        <a href="/order/" class="btn btn-danger mt-2">Get Free Price Quote</a>
      </div>
      <div class="col-md-6 text-center" data-aos="fade-left">
        <div class="row g-3 justify-content-center">
          <div class="col-6">
            <div class="p-4 rounded-3 shadow-sm h-100" style="background:#fff3f0; border-left:4px solid #e44d26;">
              <div class="fs-1 fw-bold text-danger">20K+</div>
              <div class="text-muted small">Students Served</div>
            </div>
          </div>
          <div class="col-6">
            <div class="p-4 rounded-3 shadow-sm h-100" style="background:#fff3f0; border-left:4px solid #e44d26;">
              <div class="fs-1 fw-bold text-danger">2200+</div>
              <div class="text-muted small">Expert Staff</div>
            </div>
          </div>
          <div class="col-6">
            <div class="p-4 rounded-3 shadow-sm h-100" style="background:#fff3f0; border-left:4px solid #e44d26;">
              <div class="fs-1 fw-bold text-danger">20+</div>
              <div class="text-muted small">Countries Served</div>
            </div>
          </div>
          <div class="col-6">
            <div class="p-4 rounded-3 shadow-sm h-100" style="background:#fff3f0; border-left:4px solid #e44d26;">
              <div class="fs-1 fw-bold text-danger">4.9/5</div>
              <div class="text-muted small">Avg. Rating</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════
     TIMELINE
══════════════════════════════════════════════ -->
<section class="py-5" style="background:#f8f9fa;">
  <div class="container">
    <h2 class="text-center fw-bold mb-2">Our Journey</h2>
    <p class="text-center text-muted mb-5">From a student dorm to a global leader in academic services</p>

    <div class="row justify-content-center">
      <div class="col-lg-8">

        <?php
        $timeline = [
          ['date'=>'Jan 2013',      'text'=>'Dissertation Support concept developed by a team of doctoral candidates at a top-tier university.'],
          ['date'=>'August 2013',   'text'=>'Digital platform infrastructure initiated to support advanced research projects.'],
          ['date'=>'December 2013', 'text'=>'Dissertation Help Centre goes live, offering specialized guidance for thesis development.'],
          ['date'=>'January 2014',  'text'=>'Successfully delivered our first comprehensive dissertation support project.'],
          ['date'=>'August 2014',   'text'=>'First international offices opened in the US and Australia.'],
          ['date'=>'March 2015',    'text'=>'Reached 5,000 customers and 500 native experts from UK, Australia and US.'],
          ['date'=>'December 2016', 'text'=>'Reached 20,000 customers and 1,500 native experts.'],
          ['date'=>'July 2017',     'text'=>'Support staff grows to 2,200 across all international locations.'],
        ];
        foreach ($timeline as $i => $item):
          $side = $i % 2 === 0 ? 'left' : 'right';
        ?>
        <div class="d-flex gap-3 mb-4 align-items-start" data-aos="fade-up">
          <div class="flex-shrink-0 text-center" style="min-width:90px;">
            <div class="badge rounded-pill px-3 py-2 fs-6" style="background:#e44d26;"><?php echo $item['date']; ?></div>
          </div>
          <div class="card border-0 shadow-sm flex-grow-1">
            <div class="card-body py-3 px-4">
              <p class="mb-0 text-muted"><?php echo $item['text']; ?></p>
            </div>
          </div>
        </div>
        <?php endforeach; ?>

      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════
     CTA STRIP
══════════════════════════════════════════════ -->
<section class="py-5 text-white text-center" style="background: linear-gradient(90deg,#e44d26,#ff7043);">
  <div class="container">
    <h3 class="fw-bold mb-2">Join the Dissertation Help Centre Family</h3>
    <p class="opacity-75 mb-4">Get your work done from the most trusted content provider in the Academic Space</p>
    <a href="/order/" class="btn btn-light btn-lg px-5 fw-semibold" style="color:#e44d26;">Place Your Order <i class="fa fa-chevron-right ms-1"></i></a>
  </div>
</section>

<!-- ══════════════════════════════════════════════
     MISSION & VISION
══════════════════════════════════════════════ -->
<section class="py-5 bg-white">
  <div class="container">
    <h2 class="text-center fw-bold mb-5">Culture</h2>
    <div class="row g-4 align-items-center mb-5">
      <div class="col-md-6" data-aos="fade-right">
        <h3 class="fw-bold text-danger mb-3">Our Mission</h3>
        <p class="text-muted">To empower global scholars through high-caliber academic support that adheres to the rigorous demands of higher education. We facilitate deep intellectual collaboration and deliver bespoke research solutions that redefine academic success.</p>
      </div>
      <div class="col-md-6 text-center" data-aos="fade-left">
        <div class="p-4 rounded-4" style="background:#fff3f0;">
          <i class="fa fa-bullseye fa-5x" style="color:#e44d26;"></i>
        </div>
      </div>
    </div>
    <div class="row g-4 align-items-center">
      <div class="col-md-6 text-center order-md-1 order-2" data-aos="fade-right">
        <div class="p-4 rounded-4" style="background:#fff3f0;">
          <i class="fa fa-eye fa-5x" style="color:#e44d26;"></i>
        </div>
      </div>
      <div class="col-md-6 order-md-2 order-1" data-aos="fade-left">
        <h3 class="fw-bold text-danger mb-3">Our Vision</h3>
        <p class="text-muted">To establish the global benchmark for doctoral-level academic assistance. Dissertation Help Centre strives to cultivate a new standard of excellence in the knowledge economy through innovation, integrity, and unparalleled client success.</p>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════
     COMPANY VALUES
══════════════════════════════════════════════ -->
<section class="py-5" style="background:#f8f9fa;">
  <div class="container">
    <h2 class="text-center fw-bold mb-5">Dissertation Help Centre Values</h2>
    <div class="row g-4">
      <?php
      $values = [
        ['icon'=>'fa-users',       'title'=>'Client-First',   'text'=>'We work with a client-centric approach and it is the reason we have clients in more than 20 countries globally. Our intangible products have helped our clients reach the pinnacle in their space.'],
        ['icon'=>'fa-lightbulb-o', 'title'=>'Innovation',     'text'=>'We believe in getting better each day. Hence we try to innovate new ideas and implement them in our work. Our customers are our inspiration who provoke us in discovering something unusual and innovative!'],
        ['icon'=>'fa-handshake-o', 'title'=>'Teamwork',       'text'=>'What we deliver is through teamwork. There are many challenges in every process that we address with the help of efficient and effective teamwork. We ensure that our doors are opened only to the right ones.'],
        ['icon'=>'fa-star-o',      'title'=>'Professional',   'text'=>'Acting unprofessionally is easy, but maintaining the right decorum takes a lot of positive experience. Professionalism and respectfulness helps us with recurring clients and that\'s what makes us successful.'],
      ];
      foreach ($values as $v):
      ?>
      <div class="col-md-6 col-lg-3" data-aos="zoom-in">
        <div class="card border-0 shadow-sm h-100 text-center p-4">
          <div class="mb-3">
            <i class="fa <?php echo $v['icon']; ?> fa-3x" style="color:#e44d26;"></i>
          </div>
          <h5 class="fw-bold"><?php echo $v['title']; ?></h5>
          <p class="text-muted small mb-0"><?php echo $v['text']; ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════
     SOCIAL MISSION
══════════════════════════════════════════════ -->
<section class="py-5 bg-white">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 text-center" data-aos="fade-up">
        <h2 class="fw-bold mb-4">Our Social Commitment</h2>
        <p class="text-muted">Since our inception, Dissertation Help Centre has championed the empowerment of scholars in the US, UK, and Australia through high-value, knowledge-based opportunities. We strive to elevate the academic landscape by providing a platform where doctoral experts can thrive as professional consultants and scholarly entrepreneurs.</p>
        <p class="text-muted">Our specialized panel consists of published authors and recognized researchers, whom we offer a global platform to expand their academic footprint and influence.</p>
      </div>
    </div>
  </div>
</section>

<!-- ══════════════════════════════════════════════
     CTA STRIP 2
══════════════════════════════════════════════ -->
<section class="py-5 text-white text-center" style="background: linear-gradient(90deg,#1a1a2e,#e44d26);">
  <div class="container">
    <h3 class="fw-bold mb-2">Join the Dissertation Help Centre Family</h3>
    <p class="opacity-75 mb-4">Get your work done from the most trusted content provider in the Academic Space</p>
    <a href="/order/" class="btn btn-light btn-lg px-5 fw-semibold" style="color:#e44d26;">Place Your Order <i class="fa fa-chevron-right ms-1"></i></a>
  </div>
</section>

<?php include '../includes/modal.php'; ?>
<?php include '../includes/testimonial.php'; ?>
<?php include '../includes/footer.php'; ?>
<?php include '../includes/scripts.php'; ?>

</body>
</html>
