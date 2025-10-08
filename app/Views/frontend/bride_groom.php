<?= $this->extend('layout/frontend/main') ?>
<?= $this->section('header') ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>


<section>
    <div class="login">
        <div class="container">
            <div class="row">
                <div class="inn Interest">
                    <div class="form-tit text-center">
                        <h1> Welcome to Sukkira Yogaa
                            Matrimony </h1>
                        <h4>Select your search preferance </h4>
                    </div>
                    <div class="row">
                        <div class=" col-6">
                            <div class="text-center">
                                <img src="<?= base_url('frontend/assets/images/gallery/groom-avatar.webp') ?>" alt="">
                                <a href="<?= base_url('/search_profile?gender=Male') ?>" class="button btn btn-primary mt-5">Groom</a>
                            </div>
                        </div>
                        <div class=" col-6">
                            <div class="text-center">
                                <img src="<?= base_url('frontend/assets/images/gallery/bride-avatar.webp') ?>" alt="">
                                <a href="<?= base_url('/search_profile?gender=Female') ?>" class="button btn btn-primary mt-5">Bride</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<?= $this->endSection() ?>