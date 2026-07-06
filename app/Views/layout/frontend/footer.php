  <section class="wed-hom-footer">
      <div class="container">
          <div class="row foot-supp">
              <h2><span>Free support:</span> +91 89258 51528 &nbsp;&nbsp;|&nbsp;&nbsp; <span>Email:</span>
                  skythirumanam@gmail.com</h2>
          </div>
          <div class="row wed-foot-link wed-foot-link-1">
              <div class="col-md-4">
                  <h4>About Us</h4>
                  <p>We connect brides and grooms from Hindu, Muslim, and Christian communities with trusted and
                      culturally respectful matchmaking services. Our goal is to help you find your perfect life
                      partner with ease and privacy.</p>
              </div>
              <div class="col-md-4">
                  <h4>HELP &amp; SUPPORT</h4>
                  <ul>
                      <li><a href="<?= base_url('/about') ?>">About us</a>
                      </li>
                      <li><a href="<?= base_url('/service') ?>">Service</a>
                      </li>
                      <li><a href="<?= base_url('/contact-us') ?>">Contact us</a>
                      </li>
                      <li><a href="<?= base_url('/service') ?>">Service</a>
                      </li>
                      <li><a href="<?= base_url('/blogs') ?>">Blogs</a>
                      </li>
                      <li><a href="<?= base_url('/terms-and-condition') ?>">Terms and Conditions</a>
                      </li>
                      <li><a href="<?= base_url('/privacy-policy') ?>">Privacy and Policy</a>
                      </li>
                     
                  </ul>
              </div>
              <div class="col-md-4 fot-soc">
                  <h4>Get In Touch</h4>
                  <p>Address: Trichy, Tamil Nadu</p>
                  <p><i class="fa fa-phone" aria-hidden="true"></i> <a href="tel:+918925851528" class="px-2"> 89258 51528</a></p>
                  <p><i class="fa fa-envelope-o" aria-hidden="true"> </i> <a href="mailto:skythirumanam@gmail.com
" class="px-2"> skythirumanam@gmail.com</a></p>
                  <ul>
                      <li><a href="#!"><img src="<?= base_url('frontend/assets/images/social/1.png') ?>" alt="" loading="lazy"></a></li>
                      <li><a href="#!"><img src="<?= base_url('frontend/assets/images/social/2.png') ?>" alt="" loading="lazy"></a></li>
                      <li><a href="#!"><img src="<?= base_url('frontend/assets/images/social/3.png') ?>" alt="" loading="lazy"></a></li>
                      <li><a href="#!"><img src="<?= base_url('frontend/assets/images/social/5.png') ?>" alt="" loading="lazy"></a></li>
                      <li><a href="https://wa.me/918925851528" target="_blank"><img src="<?= base_url('frontend/assets/images/social/whatsapp-icon.webp') ?>" alt="WhatsApp" loading="lazy"></a></li>
                  </ul>
              </div>
          </div>

      </div>
      <div class="container-fluid">
          <div class="row foot-count footer-bottom py-3">
              <p class="text-white ">Copyright © <span id="cry" class="text-white">2025</span> <a href="#!" target="_blank" class="text-white">Sky Matrimony.</a> All
                  rights reserved.</p>
          </div>
      </div>
  </section>

  <link rel="stylesheet" href="<?= base_url('frontend/assets/css/floating-whatsapp.css') ?>">
  <div class="floating-whatsapp">
      <a href="https://wa.me/918925851528" target="_blank">
          <img src="<?= base_url('frontend/assets/images/social/whatsapp-icon.webp') ?>" alt="WhatsApp">
      </a>
  </div>
  <div class="floating-link">
      <a href="#!">
          <img src="<?= base_url('frontend/assets/images/social/link-icon.png') ?>" alt="Link">
      </a>
  </div>
  <script>
      // Optimize slider initialization for performance
      document.addEventListener('DOMContentLoaded', function() {
          if (typeof $ !== 'undefined' && $('.slider3').slick) {
              $('.slider3').slick({
                  slidesToShow: 1,
                  slidesToScroll: 1,
                  infinite: true,
                  dots: true,
                  arrows: false,
                  autoplay: true,
                  autoplaySpeed: 4000,
                  adaptiveHeight: true,
                  lazyLoad: 'ondemand'
              });
          }
          // ...initialize other sliders similarly if needed...
      });
  </script>