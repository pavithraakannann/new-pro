<?= $this->extend('layout/frontend/main') ?>
<?= $this->section('header') ?>

<?= $this->endSection() ?>
<?= $this->section('content') ?>
<style>

.about-left-img img,
.about-right-img img {
  width: 100%;
}

.about-content {
  padding: 20px;
}

.about-quote {
  font-size: 20px;
  font-style: italic;
  font-weight: 600;
  margin-bottom: 20px;
}

.about-desc {
  font-size: 15px;
  line-height: 1.6;
  color: #ffffffff;
}

.about-extra {
  margin-top: 10px;
  font-size: 14px;
  color: #ffffffff;
}

</style>
<section>
    <div class="str">
        <div class="ban-inn ab-ban pg-cont">
            <div class="banner-image">
                <img src="<?= base_url('frontend/assets/images/ban-bg.jpg') ?>" alt="About Banner" class="w-100">
            </div>
            <div class="overlay"></div>
            <div class="container">
                <div class="row">
                    <div class="hom-ban">
                        <div class="ban-tit">
                            <h1>About Us</h1>
                            <p>Most Trusted and premium Matrimony Service in the World.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- <section>
    <div class="ab-sec2">
        <div class="container">
            <div class="row">
                <ul>
                    <li>
                        <div class="text-dark">
                            <img src="<?= base_url('frontend/assets/images/icon/prize.png') ?>" alt="">
                            <h4 class="text-dark">Verified Profiles</h4>
                            <p class="text-dark">Every profile is manually screened for authenticity.</p>
                        </div>
                    </li>
                    <li>
                        <div class="text-dark">
                            <img src="<?= base_url('frontend/assets/images/icon/trust.png') ?>" alt="">
                            <h4 class="text-dark">Trusted by Families</h4>
                            <p class="text-dark">SK Matrimony is trusted by thousands of happy families.</p>
                        </div>
                    </li>
                    <li>
                        <div class="text-dark">
                            <img src="<?= base_url('frontend/assets/images/icon/rings.png') ?>" alt="">
                            <h4 class="text-dark">2000+ Happy Matches</h4>
                            <p class="text-dark">We’ve brought together thousands of successful couples.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section> -->

<section class="about-section py-5">
  <div class="container">
    <?php foreach ($listings as $listing): ?>
      <div class="row align-items-center pt-5">
        
        <!-- Left Image -->
        <div class="col-lg-4">
          <div class="about-left-img">
            <img src="<?= base_url("uploads/about/$listing->hero_image") ?>" alt="About Image 1" class="img-fluid">
          </div>
        </div>

        <!-- Center Content -->
        <div class="col-lg-4">
          <div class="about-content text-center">
            <blockquote class="about-quote text-white">
              “ <?= $listing->heading ?><?= $listing->heading_one ?>”
            </blockquote>
            <p class="about-desc">
              <?= esc($listing->content) ?>
            </p>
            <p class="about-extra">
              <?= esc($listing->content_one) ?>
            </p>
          </div>
        </div>

        <!-- Right Image -->
        <div class="col-lg-4">
          <div class="about-right-img">
            <img src="<?= base_url("uploads/about/$listing->hero_image1") ?>" alt="About Image 2" class="img-fluid">
          </div>
        </div>

      </div>
    <?php endforeach; ?>
  </div>
</section>




<?= $this->endSection() ?>