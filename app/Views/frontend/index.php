<?= $this->extend('layout/frontend/main') ?>
<?= $this->section('header') ?>

<?= $this->endSection() ?>
<?= $this->section('content') ?>

<section>
    <div class="str">
        <div class="hom-head">
            <div class="container">
                <div class="row">
                    <?php foreach ($banners as $banner): ?>
                        <div class="hom-ban">
                            <div class="ban-tit">
                                <h1><?= $banner->heading ?></h1>
                                <h1><b><?= $banner->heading1 ?> </b></h1>
                                <p><?= $banner->content ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<section>
    <div class="hom-ban-sli">
        <div>
            <?php foreach ($banners as $banner): ?>
                <ul class="ban-sli">
                    <li>
                        <div class="image">
                            <img src="<?= base_url("uploads/banners/$banner->hero_image") ?>" alt="" loading="lazy">
                        </div>
                    </li>
                    <li>
                        <div class="image">
                            <img src="<?= base_url("uploads/banners/$banner->hero_image1") ?>" alt="" loading="lazy">
                        </div>
                    </li>
                    <li>
                        <div class="image">
                            <img src="<?= base_url("uploads/banners/$banner->hero_image1") ?>" alt="" loading="lazy">
                        </div>
                    </li>
                </ul>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section>
    <div class="str home-acces-main">
        <div class="container-fluid">
            <div class="row">
                <div class="home-tit">
                    <p>Discover Us</p>
                    <h2><span>Our Key Services</span></h2>
                </div>
                <div class="home-acces">
                    <!-- Slider Container -->
                    <div class="swiper mySwiper w-full max-w-6xl mx-auto">
                      <div class="swiper-wrapper">
                        <?php if ($profile): ?>
                          <?php foreach ($profile as $profiles): ?>
                                <?php
                                  // Resolve display name (try name, full_name, first_name)
                                  $fullName = trim($profiles->full_name ?? $profiles->first_name . ' ' . $profiles->last_name ?? '');
                                  $first = $last = '';
                                  if ($fullName !== '') {
                                    $parts = preg_split('/\s+/', $fullName);
                                    $first = $parts[0] ?? '';
                                    $last = $parts[count($parts)-1] ?? '';
                                    if ($first === $last) $last = '';
                                  }
                                  // Compute age if available or from dob
                                  $age = '';
                                  if (!empty($profiles->age)) {
                                    $age = $profiles->age;
                                  } elseif (!empty($profiles->dob) && $profiles->dob != '0000-00-00') {
                                    try {
                                      $dob = new \DateTime($profiles->dob);
                                      $now = new \DateTime();
                                      $age = $now->diff($dob)->y;
                                    } catch (\Exception $e) {
                                      $age = '';
                                    }
                                  }
                                  $imageSrc = base_url("uploads/profiles/" . ($profiles->image ?? 'default-image.jpg'));
                                ?>
                                <div class="swiper-slide">
                                  <div style="position:relative; width:320px; height:320px; border-radius:8px; overflow:hidden;">
                                    <img src="<?= $imageSrc ?>"
                                         alt="<?= esc($fullName) ?>"
                                         style="width:100%; height:100%; object-fit:cover; display:block;">
                                    <div style="position:absolute; left:8px; bottom:8px; background:rgba(0,0,0,0.65); color:#fff; padding:8px 10px; border-radius:6px; font-family:Arial, sans-serif;">
                                      <div style="font-weight:700; font-size:14px; text-transform:capitalize;"><?= esc($first) ?> <?= esc($last) ?></div>
                                      <?php if ($age !== ''): ?>
                                        <div style="font-weight:500; font-size:12px; margin-top:2px;"><?= esc($age) ?> yrs</div>
                                      <?php endif; ?>
                                    </div>
                                  </div>
                                </div>
                          <?php endforeach; ?>
                        <?php else: ?>
                          <p class="text-center">No profiles found based on the filters.</p>
                        <?php endif; ?>
                      </div>

                      <!-- Pagination Dots -->
                      <div class="swiper-pagination"></div>
                    </div>

                    <!-- SwiperJS Script -->
                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />
                    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>

                    <script>
                        var swiper = new Swiper(".mySwiper", {
                            slidesPerView: 3, // show 3 images at a time
                            spaceBetween: 20,
                            loop: true,
                            autoplay: {
                                delay: 2500,
                                disableOnInteraction: false,
                            },
                            pagination: {
                                el: ".swiper-pagination",
                                clickable: true,
                            },
                            navigation: {
                                nextEl: ".swiper-button-next",
                                prevEl: ".swiper-button-prev",
                            },
                            breakpoints: {
                                640: {
                                    slidesPerView: 1
                                },
                                1024: {
                                    slidesPerView: 6
                                }
                            }
                        });
                    </script>

                </div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="hom-cus-revi pt-0">
        <div class="container">
            <div class="row">
                <div class="home-tit">
                    <p>Our Community</p>
                    <h2><span>Couples Share Stories</span></h2>
                </div>
                <div class="slid-inn cus-revi">
                    <ul class="slider3">
                        <?php foreach ($testimonial as $testimonials): ?>
                            <li>
                                <div class="cus-revi-box" style="height: 330px;">
                                    <div class="revi-im">
                                        <img src="<?= base_url("uploads/testimonial/$testimonials->profile_img") ?>"
                                            alt="<?= esc($testimonials->name) ?>"
                                            loading="lazy" width="80" height="80">
                                        <i class="cir-com cir-1"></i>
                                        <i class="cir-com cir-2"></i>
                                        <i class="cir-com cir-3"></i>
                                    </div>
                                    <p><?= esc($testimonials->comment) ?></p>
                                    <h5><?= esc($testimonials->name) ?></h5>
                                    <?php if (!empty($testimonials->location)): ?>
                                        <span><?= esc($testimonials->location) ?></span>
                                    <?php endif; ?>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="ab-wel ">
        <div class="container">
            <div class="home-tit py-md-5">
                <p>Trusted Couples</p>
                <h2><span>Our Highlights</span></h2>
            </div>
            <div class="row">
                <?php foreach ($listings as $listing): ?>
                    <div class="col-lg-6">
                        <div class="ab-wel-lhs">
                            <span class="ab-wel-3"></span>
                            <img src="<?= base_url("uploads/highlights/$listing->hero_image") ?>" alt="" loading="lazy"
                                class="ab-wel-1" loading="lazy">
                            <img src="<?= base_url("uploads/highlights/$listing->hero_image1") ?>" alt="" loading="lazy"
                                class="ab-wel-2" loading="lazy">
                            <span class="ab-wel-4"></span>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="ab-wel-rhs">
                            <div class="ab-wel-tit">
                                <h2><?= $listing->heading ?> <em><?= $listing->heading1 ?></em></h2>
                                <?= $listing->content ?>
                            </div>
                            <div class="ab-wel-tit-1">
                                <p> <a href="#">Join now</a> and start your story today.</p>
                            </div>
                            <div class="ab-wel-tit-2">
                                <ul>
                                    <li>
                                        <div>
                                            <i class="fa fa-phone" aria-hidden="true"></i>
                                            <h4>Enquiry <em>+91 78717 70010</em></h4>
                                        </div>
                                    </li>
                                    <li>
                                        <div>
                                            <i class="fa fa-envelope-o" aria-hidden="true"></i>
                                            <h4>Get Support <em>skythirumanam@gmail.com
                                                </em></h4>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="hom-blog pt-md-5">
        <div class="container">
            <div class="row">
                <div class="home-tit">
                    <p>Blog Posts</p>
                    <h2><span>Inspire Your Journey</span></h2>
                </div>
                <div class="blog">
                    <ul>
                        <?php foreach ($blogs as $blog): ?>
                            <li>
                                <div class="blog-box ">
                                    <img src="<?= base_url("uploads/blogs/$blog->hero_image") ?>"
                                        alt="<?= esc($blog->heading) ?>"
                                        loading="lazy">
                                    <h2><?= esc($blog->heading) ?></h2>
                                    <p><?= esc($blog->meta_description) ?></p>
                                    <a href="<?= base_url("blog/$blog->slug") ?>" class="cta-dark">
                                        <span>Read more</span>
                                    </a>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="str count">
        <div class="container">
            <div class="row">
                <div class="fot-ban-inn">
                    <div class="lhs">
                        <h2>Begin With Us</h2>
                        <p>Join our trusted Hindu, Christian, and Muslim community and take the first step toward finding your perfect match. Your journey to happiness begins here—let SKY Matrimony help you write your love story.</p>
                        <a href="<?= base_url('/contact-us') ?>" class="cta-3">Help & Support</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>