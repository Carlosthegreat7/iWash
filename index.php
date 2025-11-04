<?php include 'header.php'; ?>
<style>
  .hero-bg {
    position: relative;
  }

  .hero-bg img {
    width: 100%;
    height: auto;
    display: block;
  }

  .hero-bg::after {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 1;
  }

  .welcome {
    position: relative;
    z-index: 2; 
    text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.7); 
  }
</style>
    <!-- Hero Section -->
    <section id="hero" class="hero section">

      <img src="assets/img/hero-bg2.jpg" alt="1 Elite Automotive Background" data-aos="fade-in">

      <div class="container position-relative">

        <div class="welcome position-relative" data-aos="fade-down" data-aos-delay="100">
          <h2 class="text-light">WELCOME TO 1 ELITE AUTOMOTIVE</h2>
          <p class="text-light">Your trusted partner in top-quality car care, maintenance, and repair services in Quezon City.</p>
        </div><!-- End Welcome -->

        <div class="content row gy-4">
          <div class="col-lg-4 d-flex align-items-stretch">
            <div class="why-box" data-aos="zoom-out" data-aos-delay="200">
              <h3>Why Choose 1 Elite Automotive?</h3>
              <p>
                Located at 0025 Blk 11 Don Mariano Marcos Ave., Commonwealth Extension, Fairview, Quezon City, 1 Elite Automotive offers expert detailing, maintenance, and repair services. With a passion for excellence and a commitment to quality, we treat every car like it's our own, ensuring it looks, feels, and performs at its best.
              </p>
              <div class="text-center">
                <a href="#about" class="more-btn"><span>Learn More</span> <i class="bi bi-chevron-right"></i></a>
              </div>
            </div>
          </div><!-- End Why Box -->

          <div class="col-lg-8 d-flex align-items-stretch">
            <div class="d-flex flex-column justify-content-center">
              <div class="row gy-4">

                <div class="col-xl-4 d-flex align-items-stretch">
                  <div class="icon-box" data-aos="zoom-out" data-aos-delay="300">
                    <i class="bi bi-tools"></i>
                    <h4>Expert Detailing</h4>
                    <p>Transform your car with meticulous detailing that enhances its appearance and protects its value.</p>
                  </div>
                </div><!-- End Icon Box -->

                <div class="col-xl-4 d-flex align-items-stretch">
                  <div class="icon-box" data-aos="zoom-out" data-aos-delay="400">
                    <i class="bi bi-gear"></i>
                    <h4>Precision Maintenance</h4>
                    <p>Keep your vehicle in peak condition with maintenance services performed by skilled professionals.</p>
                  </div>
                </div><!-- End Icon Box -->

                <div class="col-xl-4 d-flex align-items-stretch">
                  <div class="icon-box" data-aos="zoom-out" data-aos-delay="500">
                    <i class="bi bi-car-front-fill"></i>
                    <h4>Reliable Repairs</h4>
                    <p>Get back on the road quickly and safely with repairs that combine cutting-edge technology and care.</p>
                  </div>
                </div><!-- End Icon Box -->

              </div>
            </div>
          </div>
        </div><!-- End Content -->

      </div>

    </section>
    <!-- /Hero Section -->

    <!-- FAQ Section -->
    <section id="faq" class="faq section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Frequently Asked Questions</h2>
        <p>Find answers to common questions about our services, booking process, and policies.</p>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          <div class="col-lg-12">
            <div class="accordion" id="faqAccordion">
              <!-- FAQ Item 1 -->
              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                    <i class="bi bi-question-circle me-2"></i>
                    What are your operating hours?
                  </button>
                </h3>
                <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#faqAccordion">
                  <div class="accordion-body">
                    We are open from 8:00 AM to 8:00 PM, Monday through Sunday.
                  </div>
                </div>
              </div>

              <!-- FAQ Item 2 -->
              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                    <i class="bi bi-question-circle me-2"></i>
                    How do I make a booking?
                  </button>
                </h3>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#faqAccordion">
                  <div class="accordion-body">
                    You are required to signup and login to your account to make a booking. You can make a booking by selecting a service or promo, choosing your preferred date and time, and completing the booking form. Payment is required via GCash to confirm your booking.
                  </div>
                </div>
              </div>

              <!-- FAQ Item 3 -->
              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                    <i class="bi bi-question-circle me-2"></i>
                    What payment methods do you accept?
                  </button>
                </h3>
                <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#faqAccordion">
                  <div class="accordion-body">
                    We currently accept GCash payments only. Please make sure to upload your payment receipt when making a booking.
                  </div>
                </div>
              </div>

              <!-- FAQ Item 4 -->
              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                    <i class="bi bi-question-circle me-2"></i>
                    What is your cancellation policy?
                  </button>
                </h3>
                <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#faqAccordion">
                  <div class="accordion-body">
                    Cancellations must be made at least 24 hours before your scheduled appointment. Please refer to our Terms and Conditions for more details about refunds.
                  </div>
                </div>
              </div>

              <!-- FAQ Item 5 -->
              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive">
                    <i class="bi bi-question-circle me-2"></i>
                    How many bookings can you accommodate per time slot?
                  </button>
                </h3>
                <div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#faqAccordion">
                  <div class="accordion-body">
                    We can accommodate up to three appointments per time slot due to space constraints and to maintain service quality.
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- End FAQ Section -->

    <!-- About Section -->
    <section id="about" class="about section">

      <div class="container">

        <div class="row gy-4 gx-5">

          <div class="col-lg-6 position-relative align-self-start" data-aos="fade-up" data-aos-delay="200">
            <img src="assets/img/hero-bg3.jpg" class="img-fluid" alt="1 Elite Automotive Shop">
          </div>

          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
            <h3>About Us</h3>
            <p>
              Located at 0025 Blk 11 Don Mariano Marcos Ave., Commonwealth Extension, Fairview, Quezon City, 1 Elite Automotive provides top-quality auto services to car owners across the area. We proudly serve Fairview and surrounding communities with expert detailing, maintenance, and repair services. No matter where you are in Quezon City, trust that the skilled team at 1 Elite Automotive is ready to meet all your car care needs with professionalism and precision.
            </p>
            <ul>
              <li>
                <i class="fa-solid fa-wrench"></i>
                <div>
                  <h5>Top-notch Service</h5>
                  <p>
                    1 Elite Automotive is your one-stop destination for all your car care needs. Founded on a passion for excellence, our shop is driven by a commitment to provide top-tier automotive services that exceed expectations. From meticulous detailing to precise maintenance and repair, we treat every car like it's our own.
                  </p>
                </div>
              </li>
              <li>
                <i class="fa-solid fa-user-gear"></i>
                <div>
                  <h5>Skilled Professionals</h5>
                  <p>
                    Our team is made up of highly skilled professionals who bring years of expertise and an eye for detail to every job. We understand that your vehicle is more than just a mode of transportation—it's an investment, a statement, and a part of your daily life. That's why we focus on delivering not just services, but experiences that leave your car looking, feeling, and running its best.
                  </p>
                </div>
              </li>
              <li>
                <i class="fa fa-check-circle"></i>

                <div>
                  <h5>Quality You Can Trust</h5>
                  <p>
                    At 1 Elite Automotive, we combine cutting-edge technology with old-fashioned care, ensuring that every car receives the attention it deserves. Whether you're looking for a quick tune-up, a complete detailing, or specialized repairs, we've got you covered.
                  </p>
                </div>
              </li>
            </ul>
          </div>

        </div>

      </div>

    </section>
    <!-- /About Section -->

    <!-- Services Section -->
     <section id="services" class="services section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Our Services</h2>
        <p>Explore a range of premium car care solutions designed to meet your vehicle's needs, delivering quality and excellence every time.</p>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-5">
          <?php
          $services = $db->getServiceRecords(); 
          while ($service = $services->fetch_assoc()) {
            $pricingDetails = $db->getPricingByService($service['service_ID']);
            if ($pricingDetails && $pricingDetails->num_rows > 0) {
          ?>
            <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
              <div class="service-item">
                <div class="details position-relative">
                  <div class="icon">
                    <i class="bi bi-activity"></i>
                  </div>
                  <h3><?= htmlspecialchars(ucwords($service['service_name'])) ?></h3>
                  <table class="table table-bordered mt-3">
                    <thead>
                      <tr>
                        <th>Vehicle Size</th>
                        <th>Price</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      while ($pricing = $pricingDetails->fetch_assoc()) {
                      ?>
                        <tr>
                          <td><?= htmlspecialchars(ucwords($pricing['size_name'])) ?></td>
                          <td>₱<?= htmlspecialchars(number_format($pricing['price'], 2)) ?></td>
                        </tr>
                      <?php
                      }
                      ?>
                    </tbody>
                  </table>
                  <p class="mt-3"><?= htmlspecialchars($service['service_desc']) ?></p>
                  <div class="text-center mt-3">
                    <a href="login-customer.php" class="btn btn-success">Book Now</a>
                  </div>
                </div>
              </div>
            </div>
          <?php
            }
          }
          ?>
        </div>
      </div>
    </section>


    <section id="doctors" class="services section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Promotions</h2>
        <p>Discover exclusive offers on premium car care solutions, crafted to provide exceptional quality and meet all your vehicle's needs.</p>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-5">
          <?php
          $promos = $db->getPromoRecords(); 
          while ($promo = $promos->fetch_assoc()) {
            $promo_pricingDetails = $db->getPricingByPromo($promo['promo_ID']);
            if ($promo_pricingDetails && $promo_pricingDetails->num_rows > 0) {
              ?>
            <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
              <div class="service-item">
                <div class="details position-relative">
                  <div class="icon">
                    <i class="bi bi-activity"></i>
                  </div>
                  <h3><?= htmlspecialchars(ucwords($promo['promo_name'])) ?></h3>
                  <table class="table table-bordered mt-3">
                    <thead>
                      <tr>
                        <th>Vehicle Size</th>
                        <th>Price</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      while ($promo_pricing = $promo_pricingDetails->fetch_assoc()) {
                      ?>
                        <tr>
                          <td><?= htmlspecialchars(ucwords($promo_pricing['size_name'])) ?></td>
                          <td>₱<?= htmlspecialchars(number_format($promo_pricing['price'], 2)) ?></td>
                        </tr>
                      <?php
                      }
                      ?>
                    </tbody>
                  </table>
                  <p class="mt-3"><?= htmlspecialchars($promo['promo_desc']) ?></p>
                  <div class="text-center mt-3">
                    <a href="login-customer.php" class="btn btn-success">Book Now</a>
                  </div>
                </div>
              </div>
            </div>
          <?php
            }
          }
          ?>
        </div>
      </div>
    </section>

    <section id="testimonials" class="testimonials section">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-5 info" data-aos="fade-up" data-aos-delay="100">
            <h3>Testimonials</h3>
            <p>
              Testimonials offer a glimpse into the experiences of our valued clients. They reflect the quality of our services, the trust we've built, and the commitment we bring to every project. Hear from those who have trusted us to care for their vehicles and see why 1 Elite Automotive stands out.
            </p>
          </div>

          <div class="col-lg-7" data-aos="fade-up" data-aos-delay="200">

            <div class="swiper init-swiper">
              <script type="application/json" class="swiper-config">
                {
                  "loop": true,
                  "speed": 600,
                  "autoplay": {
                    "delay": 5000
                  },
                  "slidesPerView": "auto",
                  "pagination": {
                    "el": ".swiper-pagination",
                    "type": "bullets",
                    "clickable": true
                  }
                }
              </script>
              <div class="swiper-wrapper">

                <div class="swiper-slide">
                  <div class="testimonial-item">
                    <div class="d-flex">
                      <img src="assets/img/testimonials/ceo.png" class="testimonial-img flex-shrink-0" alt="">
                      <div>
                        <h3>Earl Nucum</h3>
                        <h4>Founder & CEO</h4>
                        <div class="stars">
                          <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                        </div>
                      </div>
                    </div>
                    <p>
                      <i class="bi bi-quote quote-icon-left"></i>
                      <span>IT BEGAN WITH A PASSION...
                      At 1 Elite Automotive, founded by Earl Nucum, we are a team of automotive professionals dedicated to providing premium car care. We specialize in expert detailing, precision maintenance, and repairs that keep your vehicle in peak condition. Our commitment to quality is simple: "Excellence is found in the details." Every service we provide is driven by our passion for perfection, ensuring your car looks and performs at its absolute best.</span>
                      <i class="bi bi-quote quote-icon-right"></i>
                    </p>
                  </div>
                </div><!-- End testimonial item -->

              </div>
              <div class="swiper-pagination"></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="contact" class="contact section">
       <div class="container section-title" data-aos="fade-up">
        <h2>Contact</h2>
        <p>If you have any questions or need assistance, please reach out to us through the contact information below. We are here to help!</p>
      </div>
      <div class="mb-5" data-aos="fade-up" data-aos-delay="200">
        <iframe style="border:0; width: 100%; height: 270px;" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3859.186094815144!2d121.08372077493327!3d14.702065774584776!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397ba73919ec0d5%3A0xa133d31ca5ced42f!2s0025%2C%2011%20Don%20Mariano%20Marcos%20Ave%2C%20Quezon%20City%2C%20Metro%20Manila!5e0!3m2!1sen!2sph!4v1736400312455!5m2!1sen!2sph" frameborder="0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>


      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4">
          <div class="col-lg-4">
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
              <i class="bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h3>Location</h3>
                <p><?= $system_info['address'] ?></p>
              </div>
            </div>
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
              <i class="bi bi-telephone flex-shrink-0"></i>
              <div>
                <h3>Call Us</h3>
                <p><?= $system_info['contact'] ?></p>
              </div>
            </div>
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="500">
              <i class="bi bi-envelope flex-shrink-0"></i>
              <div>
                <h3>Email Us</h3>
                <p><?= $system_info['email'] ?></p>
              </div>
            </div>
          </div>

          <div class="col-lg-8">
            <form id="contact-form" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200" autocomplete="off">
              <div class="row gy-4">

                <div class="col-md-6">
                  <input type="text" name="name" class="form-control" placeholder="Your Name" required="">
                </div>

                <div class="col-md-6 ">
                  <input type="email" class="form-control" name="email" placeholder="Your Email" required="">
                </div>

                <div class="col-md-12">
                  <input type="text" class="form-control" name="subject" placeholder="Subject" required="">
                </div>

                <div class="col-md-12">
                  <textarea class="form-control" name="message" rows="6" placeholder="Message" required=""></textarea>
                </div>

                <div class="col-md-12 text-center">
                  <!-- <div class="loading">Loading</div>
                  <div class="error-message"></div>
                  <div class="sent-message">Your message has been sent. Thank you!</div> -->

                  <button type="submit">Send Message</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>

  <?php include 'footer.php'; ?>

<script>
  
  $(document).ready(function() {
    $('#contact-form').submit(function(e) {
        e.preventDefault();

        var formData = new FormData($(this)[0]);

        // Add action parameter
        formData.append('action', 'contact_form');

        showSweetAlert("Please wait", "An email message will be sent to your email shortly.", "info"); //FORMAT: TITLE, TEXT, ICON

        $.ajax({
            type: 'POST',
            url: 'includes/processes.php',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.success) {
                  showSweetAlert("Sent successfully", response.message, "success", "index.php?#contact"); //FORMAT: TITLE, TEXT, ICON, URL
                } else {
                  showSweetAlert("Failed to send", response.message, "error"); //FORMAT: TITLE, TEXT, ICON, URL
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });
  });

</script>